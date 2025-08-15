<?php

namespace app\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "purchase-order".
 *
 * @property int $id
 * @property string|null $no
 * @property string|null $date
 * @property string|null $due_date
 * @property int|null $contact_id
 * @property float|null $total
 * @property int|null $status
 * @property int|null $payment_status
 * @property string $note
 * @property string $pemesan
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property int|null $total_sebelum_potongan
 * @property int|null $potongan
 * @property int|null $total_sebelum_pajak
 * @property int|null $jenis_pajak_id
 * @property int|null $pajak_nilai
 * @property int|null $pajak_total
 *
 * @property Contact $contact
 * @property JenisPajak $jenisPajak
 * @property PurchaseOrderItem[] $purchaseOrderItems
 * @property FakturPembelian[] $fakturPembelians
 * @property PenerimaanBarang[] $penerimaanBarangs
 * @property User $createdBy
 * @property User $updatedBy
 */
class PurchaseOrder extends \yii\db\ActiveRecord
{
    const STATUS_DRAFT = 0;
    const STATUS_PUBLISH = 99;

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
            [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
            [
                'class' => 'mdm\autonumber\Behavior',
                'attribute' => 'no', // required
                'value' => 'PO/'.date('Y/m').'/?' , // format auto number. '?' will be replaced with generated number
                'digit' => 4 // optional, default to null.
            ],
        ];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'purchase_order';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date', 'contact_id', 'no'], 'required'],
            [['no'], 'string'],
            [['no'], 'unique'],
            [['total', 'potongan', 'total_sebelum_potongan', 'total_sebelum_pajak', 'pajak_nilai', 'pajak_total'], 'default', 'value'=>0],
            [['date', 'due_date', 'created_at', 'updated_at', 'note', 'pemesan'], 'safe'],
            [['contact_id', 'status', 'payment_status', 'created_by', 'updated_by', 'jenis_pajak_id'], 'integer'],
            [['total', 'potongan', 'total_sebelum_potongan', 'total_sebelum_pajak', 'pajak_nilai', 'pajak_total'], 'number'],
            [['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contact::className(), 'targetAttribute' => ['contact_id' => 'id']],
            [['jenis_pajak_id'], 'exist', 'skipOnError' => true, 'targetClass' => JenisPajak::className(), 'targetAttribute' => ['jenis_pajak_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'date' => 'Date',
            'due_date' => 'Due Date',
            'contact_id' => 'Contact',
            'total' => 'Total',
            'status' => 'Status',
            'note' => 'Catatan',
            'pemesan' => 'Pemesan',
            'jenis_pajak_id' => 'Jenis Pajak',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    public function getFullname(){
        return $this->no.' - '.Yii::$app->formatter->asCurrency($this->total);
    }

    public function addEmptyItem(){
        $item = new PurchaseOrderItem();
        $item->purchase_order_id = $this->id;
        $item->qty = 1;
        $item->save(false);
    }

    public function getNoDanTotal(){
        return $this->getNo().' - '.Yii::$app->formatter->asCurrency($this->total);
    }
    public function getNoContactDanTotal(){
        return $this->getNo().' - '.( $this->contact ? $this->contact->name: '-' ).' - '.Yii::$app->formatter->asCurrency($this->total);
    }

    public function beforeValidate()
    {
        if($this->jenis_pajak_id == 0){
            $this->jenis_pajak_id = null;
        }

        Yii::info("jenis pajak: ". gettype($this->jenis_pajak_id));
        return parent::beforeValidate();
    }

    public function beforeSave($insert)
    {
        $this->calculateTotal();
        return parent::beforeSave($insert);
    }

    public function calculateTotal(){

        if(empty($this->potongan))
            $this->potongan = 0;

        $this->total_sebelum_potongan = $this->getPurchaseOrderItems()->sum('total');
        $this->total_sebelum_pajak = $this->total_sebelum_potongan - ((float) $this->potongan);

        $this->pajak_total = 0;

        if($this->jenis_pajak_id) {
            $this->pajak_nilai = $this->jenisPajak->tax;
            $this->pajak_total = $this->total_sebelum_pajak * $this->pajak_nilai / 100;
        }
        $this->total = $this->total_sebelum_pajak + $this->pajak_total;
    }

    /**
     * Gets query for [[Contact]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getContact()
    {
        return $this->hasOne(Contact::className(), ['id' => 'contact_id']);
    }


    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }
    public function getUpdatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'updated_by']);
    }

    /**
     * Gets query for [[PurchaseOrderItem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::className(), ['purchase_order_id' => 'id']);
    }
    public function getPenerimaanBarangs()
    {
        return $this->hasMany(PenerimaanBarang::className(), ['purchase_order_id' => 'id']);
    }
    public function getFakturPembelians()
    {
        return $this->hasMany(FakturPembelian::className(), ['purchase_order_id' => 'id']);
    }

    public function getJenisPajak(){
        return $this->hasOne(JenisPajak::class, ['id'=>'jenis_pajak_id']);
    }

}
