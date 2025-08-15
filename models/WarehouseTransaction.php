<?php

namespace app\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "warehouse_transaction".
 *
 * @property int $id
 * @property string|null $date
 * @property int|null $type
 * @property int $product_id
 * @property int $gudang_id
 * @property int $ref_gudang_id // tujuan atau sumber gudang
 * @property int $batch_id
 * @property float|null $qty
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 * @property string $note
 * @property int $is_valid
 * @property int|null $stock_opname_id
 *
 * @property Product $product
 * @property Batch $batch
 * @property Gudang $gudang
 * @property Gudang $refGudang
 * @property User $createdBy
 * @property User $updatedBy
 * @property StockOpname $stockOpname
 */
class WarehouseTransaction extends \yii\db\ActiveRecord
{
    const TYPE_DEBIT = 1;
    const TYPE_CREDIT = 2;
    const TYPE_HILANG = 3;
    const TYPE_RUSAK = 4;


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
                'value' => 'WT/' . date('Y/m') . '/?', // format auto number. '?' will be replaced with generated number
                'digit' => 6 // optional, default to null.
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'warehouse_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date', 'created_at', 'updated_at', 'note'], 'safe'],
            [['type', 'product_id', 'created_by', 'updated_by', 'gudang_id', 'ref_gudang_id', 'batch_id', 'is_valid', 'stock_opname_id'], 'integer'],
            [['product_id', 'qty', 'type', 'date', 'gudang_id', 'batch_id'], 'required'],
            [['qty'], 'number'],
            [['is_valid'], 'default', 'value' => 0],
            [['batch_id'], 'validateBatch'],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
            [['stock_opname_id'], 'exist', 'skipOnError' => true, 'targetClass' => StockOpname::className(), 'targetAttribute' => ['stock_opname_id' => 'id']],
            [['gudang_id'], 'exist', 'skipOnError' => true, 'targetClass' => Gudang::className(), 'targetAttribute' => ['gudang_id' => 'id']],
            [['ref_gudang_id'], 'exist', 'skipOnError' => true, 'targetClass' => Gudang::className(), 'targetAttribute' => ['ref_gudang_id' => 'id']],
            [['batch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Batch::className(), 'targetAttribute' => ['batch_id' => 'id']],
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
            'type' => 'Type',
            'product_id' => 'Product',
            'gudang_id' => 'Gudang',
            'stock_opname_id' => 'Stock Opname',
            'ref_gudang_id' => 'Ref Gudang',
            'batch_id' => 'Batch',
            'qty' => 'Qty',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'note' => 'Catatan',
        ];
    }

    public static function getTypeList()
    {
        return [
            self::TYPE_DEBIT => 'IN',
            self::TYPE_CREDIT => 'OUT',
            self::TYPE_HILANG => 'Hilang',
            self::TYPE_RUSAK => 'Rusak',
        ];
    }

    public function getTypeString()
    {
        return self::getTypeList()[$this->type];
    }

    public function getTypeHtml()
    {
        switch ($this->type) {
            case self::TYPE_CREDIT:
                return '<span class="badge bg-danger">OUT</span>';
            case self::TYPE_DEBIT:
                return '<span class="badge bg-success">IN</span>';
            case self::TYPE_HILANG:
                return '<span class="badge bg-warning">Hilang</span>';
            case self::TYPE_RUSAK:
                return '<span class="badge bg-secondary">Rusak</span>';
        }
    }

    public function validateBatch()
    {
        $batch = Batch::findOne($this->batch_id);
        if (!$batch) {
            $this->addError('batch_id', "Batch wajib di pilih");
        }

        // Jika jenis masuk
        if ($this->type != WarehouseTransaction::TYPE_DEBIT) {
            $batch_qty = $batch->qty;
            if (!$this->isNewRecord) {
                $batch_qty = $batch->getQtyExcept($this->id);

            }
            if ($this->qty > $batch_qty) {
                $this->addError("qty", "Stock tidak mencukupi");
            }
        }
    }


    public function afterSave($insert, $changedAttributes)
    {
        $this->batch->updateStock();
        $this->updateWHTransRusak();
        parent::afterSave($insert, $changedAttributes);
    }

    public function beforeDelete()
    {
        $this->deleteWhTransRusak();
        return parent::beforeDelete(); // TODO: Change the autogenerated stub
    }

    public function afterDelete()
    {
        $this->batch->updateStock();
        $this->deleteWhTransRusak();
        parent::afterDelete();
    }

    public function updateWHTransRusak()
    {
        $whrusak = WarehouseTransactionRusak::findOne(['warehouse_transaction_id' => $this->id]);
        if ($this->type == self::TYPE_RUSAK) {
            if (!$whrusak) {
                $whrusak = new WarehouseTransactionRusak();
            }

            $whrusak->warehouse_transaction_id = $this->id;
            $whrusak->type = WarehouseTransactionRusak::TYPE_DEBIT;
            $whrusak->date = $this->date;
            $whrusak->qty = $this->qty;
            $whrusak->note = $this->note;
            $whrusak->product_id = $this->product_id;
            $whrusak->gudang_id = $this->gudang_id;

            $whrusak->save();
        } else {
            if ($whrusak)
                $whrusak->delete();
        }
    }

    public function deleteWhTransRusak(){
        $whrusak = WarehouseTransactionRusak::findOne(['warehouse_transaction_id' => $this->id]);
        if($whrusak) $whrusak->delete();
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'product_id']);
    }

    public function getBatch()
    {
        return $this->hasOne(Batch::className(), ['id' => 'batch_id']);
    }

    public function getGudang()
    {
        return $this->hasOne(Gudang::className(), ['id' => 'gudang_id']);
    }

    public function getRefGudang()
    {
        return $this->hasOne(Gudang::className(), ['id' => 'ref_gudang_id']);
    }

    public function getStockOpname()
    {
        return $this->hasOne(StockOpname::className(), ['id' => 'stock_opname_id']);
    }


    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'updated_by']);
    }


    private $__surat_jalan = null;
    public function getSuratJalan()
    {
        if($this->__surat_jalan) return $this->__surat_jalan;

        $surat_jalan_product = SuratJalanProduct::find()
            ->where(['warehouse_transaction_id'=> $this->id])
            ->one();

        if($surat_jalan_product){
            /* @var $surat_jalan_product SuratJalanProduct */
            $this->__surat_jalan = $surat_jalan_product->suratJalan;
            return $this->__surat_jalan;
        }

        return null;
    }

    private $__penerimaan_barang_product = null;
    public function getPenerimaanBarangProduct()
    {
        if($this->__penerimaan_barang_product) return $this->__penerimaan_barang_product;

        $penerimaan_barang_product = PenerimaanBarangProduct::find()
            ->where(['warehouse_transaction_id'=> $this->id])
            ->one();

        if($penerimaan_barang_product){
            /* @var $penerimaan_barang_product PenerimaanBarangProduct */
            $this->__penerimaan_barang_product = $penerimaan_barang_product;
            return $this->__penerimaan_barang_product;
        }

        return null;
    }
}
