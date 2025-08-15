<?php

namespace app\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "stock_opname".
 *
 * @property int $id
 * @property string $no
 * @property int $gudang_id
 * @property string $date
 * @property int|null $status
 * @property string|null $penanggung_jawab_nama
 * @property string|null $penanggung_jawab_no_hp
 * @property string|null $note
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property Gudang $gudang
 * @property StockOpnameWhTransaction[] $stockOpnameWhTransactions
 * @property StockOpnameProduct[] $stockOpnameProducts
 * @property User $createdBy
 * @property User $updatedBy
 */
class StockOpname extends \yii\db\ActiveRecord
{
    const STATUS_DRAFT = 0;
    const STATUS_PUBLISH = 1;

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
                'value' => 'S.OPNAME/' . date('Y/m') . '/?', // format auto number. '?' will be replaced with generated number
                'digit' => 4 // optional, default to null.
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'stock_opname';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['gudang_id', 'date'], 'required'],
            [['gudang_id', 'status'], 'integer'],
            [['date'], 'safe'],
            [['note'], 'string'],
            [['no'], 'string', 'max' => 50],
            [['penanggung_jawab_nama'], 'string', 'max' => 200],
            [['penanggung_jawab_no_hp'], 'string', 'max' => 20],
            [['no'], 'unique'],
            [['gudang_id'], 'exist', 'skipOnError' => true, 'targetClass' => Gudang::class, 'targetAttribute' => ['gudang_id' => 'id']],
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
            'gudang_id' => 'Gudang',
            'date' => 'Date',
            'status' => 'Status',
            'penanggung_jawab_nama' => 'Png. Jawab Nama',
            'penanggung_jawab_no_hp' => 'Png. Jawab No Hp',
            'note' => 'Note',
        ];
    }

    public static function getStatusList()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_PUBLISH => 'Publish'
        ];
    }

    public function getStatusString(){
        return self::getStatusList()[$this->status];
    }
    public function getStatusHtml(){
        if($this->status == self::STATUS_PUBLISH){
            return '<span class="badge bg-success">Publish</span>';
        }
        if($this->status == self::STATUS_DRAFT){
            return '<span class="badge bg-secondary">Draft</span>';
        }
        return '';
    }

    public function afterSave($insert, $changedAttributes)
    {
        $this->unlockProduct();
        parent::afterSave($insert, $changedAttributes);
    }

    public function afterDelete()
    {
        $this->unlockProduct();
        parent::afterDelete();
    }

    public function unlockProduct(){
        foreach(Product::find()->where('EXISTS (SELECT * FROM stock_opname_product WHERE product.id = product_id AND stock_opname_id=:id)', [
            ':id'=>$this->id
        ])->all() as $product){
            /* @var Product $product */
            $product->is_locked = 0;
            $product->save();
        }
    }

    /**
     * Gets query for [[Gudang]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGudang()
    {
        return $this->hasOne(Gudang::class, ['id' => 'gudang_id']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    /**
     * Gets query for [[StockOpnameWhTransactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStockOpnameWhTransactions()
    {
        return $this->hasMany(StockOpnameWhTransaction::class, ['stock_opname_id' => 'id']);
    }
    public function getStockOpnameProducts()
    {
        return $this->hasMany(StockOpnameProduct::class, ['stock_opname_id' => 'id']);
    }
}
