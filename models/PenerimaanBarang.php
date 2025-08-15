<?php

namespace app\models;

use thamtech\uuid\helpers\UuidHelper;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "penerimaan_barang".
 *
 * @property int $id
 * @property string|null $no
 * @property string $date
 * @property string $no_surat_jalan
 * @property int $contact_id
 * @property int|null $purchase_order_id
 * @property int|null $faktur_pembelian_id
 * @property string|null $nama_pengirim
 * @property string|null $no_hp_pengirim
 * @property string|null $nama_penerima
 * @property string|null $note
 * @property string|null $file
 * @property int $status
 * @property int|null $gudang_id
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property Contact $contact
 * @property Gudang $gudang
 * @property PenerimaanBarangProduct[] $penerimaanBarangProducts
 * @property PurchaseOrder $purchaseOrder
 * @property FakturPembelian $fakturPembelian
 * @property User $createdBy
 * @property User $updatedBy
 */
class PenerimaanBarang extends \yii\db\ActiveRecord
{
    const STATUS_DRAFT = 0;
    const STATUS_PUBLISH = 1;

    const UPLOAD_PATH = '@app/uploads/penerimaan-barang/';

    public $file_upload;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'penerimaan_barang';
    }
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
                'value' => 'PEN.B/' . date('Y/m') . '/?', // format auto number. '?' will be replaced with generated number
                'digit' => 4 // optional, default to null.
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date', 'no_surat_jalan', 'contact_id', 'gudang_id', 'nama_penerima','nama_pengirim', 'no_hp_pengirim'], 'required'],
            [['date', 'created_at', 'updated_at', 'nama_penerima'], 'safe'],
            [['contact_id', 'purchase_order_id', 'created_by', 'updated_by', 'status', 'gudang_id', 'faktur_pembelian_id'], 'integer'],
            [['note', 'file'], 'string'],
            [['no'], 'string', 'max' => 50],
            [['no_surat_jalan', 'nama_pengirim', 'no_hp_pengirim', 'nama_penerima'], 'string', 'max' => 100],
            [['no'], 'unique'],
            [['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contact::class, 'targetAttribute' => ['contact_id' => 'id']],
            [['purchase_order_id'], 'exist', 'skipOnError' => true, 'targetClass' => PurchaseOrder::class, 'targetAttribute' => ['purchase_order_id' => 'id']],
            [['gudang_id'], 'exist', 'skipOnError' => true, 'targetClass' => Gudang::class, 'targetAttribute' => ['gudang_id' => 'id']],
            [['faktur_pembelian_id'], 'exist', 'skipOnError' => true, 'targetClass' => FakturPembelian::class, 'targetAttribute' => ['faktur_pembelian_id' => 'id']],
            ['file_upload', 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf', 'png', 'jpg', 'jpeg'], 'mimeTypes' => ['application/pdf', 'image/png', 'image/jpg', 'image/jpeg']]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'no' => 'No',
            'date' => 'Date',
            'no_surat_jalan' => 'No Surat Jalan',
            'contact_id' => 'Contact',
            'purchase_order_id' => 'Purchase Order',
            'faktur_pembelian_id' => 'Faktur Pembelian',
            'gudang_id' => 'Gudang',
            'nama_pengirim' => 'Nama Pengirim',
            'no_hp_pengirim' => 'No Hp Pengirim',
            'nama_penerima' => 'Nama Penerima',
            'note' => 'Note',
            'file' => 'File Scan Surat Jalan',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    public function attributeHints()
    {
        return [
            'file'=>'Format file PDF/Gambar PNG,JPG max 2MB'
        ];
    }
    public function getFullname()
    {
        return $this->no;
    }

    public function uploadFile()
    {
        if ($this->file_upload) {
            $path = $this->getUploadPath();
            $filename = UuidHelper::uuid() . '.' . $this->file_upload->extension;
            $this->file_upload->saveAs($path . $filename);
            $this->file = $filename;
            $this->save(false);
        }
        return true;
    }

    public function getUploadPath()
    {
        return Yii::getAlias(self::UPLOAD_PATH);
    }

    public static function getStatusList(){
        return [
            self::STATUS_DRAFT=>'Draft',
            self::STATUS_PUBLISH=>'Publish',
        ];
    }
    public function  getStatusString(){
        return self::getStatusList()[$this->status];
    }

    public function  getStatusHtml(){
        if($this->status == self::STATUS_DRAFT){
            return '<span class="badge bg-secondary">Draft</span>';
        }
        if($this->status == self::STATUS_PUBLISH){
            return '<span class="badge bg-success">Publish</span>';
        }
    }

    public function isDraft(){
        return $this->status == self::STATUS_DRAFT;
    }

    public function isPublish(){
        return $this->status == self::STATUS_PUBLISH;
    }

    public function afterSave($insert, $changedAttributes)
    {

        if($this->isDraft()){
            foreach($this->penerimaanBarangProducts as $pbProduct){
                if($pbProduct->warehouseTransaction){
                    $pbProduct->warehouseTransaction->delete();
                }
            }
        }

        if($this->isPublish()){
            foreach($this->penerimaanBarangProducts as $pbProduct){
                $pbProduct->generateWarehouseTransaction();
            }
        }

        parent::afterSave($insert, $changedAttributes);
    }


    /**
     * Gets query for [[Contact]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getContact()
    {
        return $this->hasOne(Contact::class, ['id' => 'contact_id']);
    }

    /**
     * Gets query for [[PenerimaanBarangProducts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPenerimaanBarangProducts()
    {
        return $this->hasMany(PenerimaanBarangProduct::class, ['penerimaan_barang_id' => 'id']);
    }

    /**
     * Gets query for [[PurchaseOrder]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::class, ['id' => 'purchase_order_id']);
    }
    public function getGudang()
    {
        return $this->hasOne(Gudang::class, ['id' => 'gudang_id']);
    }
    public function getFakturPembelian()
    {
        return $this->hasOne(FakturPembelian::class, ['id'=>'faktur_pembelian_id']);
    }
    public function getCreatedBy(){
        return $this->hasOne(User::class, ['id'=>'created_by']);
    }
    public function getUpdatedBy(){
        return $this->hasOne(User::class, ['id'=>'updated_by']);
    }
}
