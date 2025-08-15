<?php

namespace app\models;

use Yii;
use yii\base\ErrorException;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "supplier_retur_item".
 *
 * @property int $id
 * @property int $supplier_retur_id
 * @property int $product_id
 * @property int $gudang_id
 * @property int $batch_id
 * @property float|null $qty_bagus
 * @property float|null $qty_rusak
 * @property float|null $catatan
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $bagus_warehouse_transaction_id
 * @property int|null $warehouse_transaction_rusak_id
 *
 * @property User $createdBy
 * @property Gudang $gudang
 * @property Batch $batch
 * @property WarehouseTransaction $bagusWarehouseTransaction
 * @property WarehouseTransactionRusak $warehouseTransactionRusak
 * @property Product $product
 * @property SupplierRetur $supplierRetur
 * @property User $updatedBy
 */
class SupplierReturItem extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'supplier_retur_item';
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
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['supplier_retur_id', 'product_id', 'qty_bagus', 'qty_rusak'], 'required'],
            [['supplier_retur_id', 'product_id', 'created_by', 'updated_by', 'gudang_id', 'batch_id', 'bagus_warehouse_transaction_id', 'warehouse_transaction_rusak_id'], 'integer'],
            [['qty_bagus', 'qty_rusak'], 'number'],
            [['qty_bagus', 'qty_rusak'], 'default', 'value' => 0],
            [['created_at', 'updated_at', 'catatan'], 'safe'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
            [['supplier_retur_id'], 'exist', 'skipOnError' => true, 'targetClass' => SupplierRetur::class, 'targetAttribute' => ['supplier_retur_id' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['gudang_id'], 'exist', 'skipOnError' => true, 'targetClass' => Gudang::class, 'targetAttribute' => ['gudang_id' => 'id']],
            [['batch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Batch::class, 'targetAttribute' => ['batch_id' => 'id']],
            [['bagus_warehouse_transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => WarehouseTransaction::class, 'targetAttribute' => ['bagus_warehouse_transaction_id' => 'id']],
            [['warehouse_transaction_rusak_id'], 'exist', 'skipOnError' => true, 'targetClass' => WarehouseTransactionRusak::class, 'targetAttribute' => ['warehouse_transaction_rusak_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'supplier_retur_id' => 'Supplier Retur',
            'product_id' => 'Product',
            'gudang_id' => 'Gudang',
            'batch_id' => 'Batch',
            'bagus_warehouse_transaction_id' => 'Ref. Warehouse Transaction Barang Bagus',
            'qty_bagus' => 'Qty Bagus',
            'qty_rusak' => 'Qty Rusak',
            'catatan' => 'Catatan',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    public function generateWarehouseTransaction()
    {
        if ($this->qty_bagus > 0) {
            $wh_bagus = $this->bagusWarehouseTransaction;
            if (!$wh_bagus) {
                $wh_bagus = new WarehouseTransaction();
            }

            $wh_bagus->date = $this->supplierRetur->date;
            $wh_bagus->type = WarehouseTransaction::TYPE_CREDIT;
            $wh_bagus->product_id = $this->product_id;
            $wh_bagus->gudang_id = $this->gudang_id;
            $wh_bagus->batch_id = $this->batch_id;
            $wh_bagus->qty = $this->qty_bagus;
            $wh_bagus->note = 'Supplier Retur Barang Bagus. Ref : ' . $this->supplierRetur->no;
            if (!$wh_bagus->save()) {
                throw new ErrorException("Gagal menyimpan warehouse transaction barang bagus");
            }

            $this->bagus_warehouse_transaction_id = $wh_bagus->id;
            if (!$this->save()) {
                throw new ErrorException("Gagal menyimpan warehouse transaction");
            }
        }
        if ($this->qty_rusak > 0) {
            $wh_rusak = $this->warehouseTransactionRusak;
            if (!$wh_rusak) {
                $wh_rusak = new WarehouseTransactionRusak();
            }

            $wh_rusak->date = $this->supplierRetur->date;
            $wh_rusak->type = WarehouseTransactionRusak::TYPE_CREDIT;
            $wh_rusak->product_id = $this->product_id;
            $wh_rusak->gudang_id = $this->gudang_id;
            $wh_rusak->qty = $this->qty_rusak;
            $wh_rusak->note = 'Supplier Retur Barang Rusak. Ref : ' . $this->supplierRetur->no;
            if (!$wh_rusak->save()) {
                throw new ErrorException("Gagal menyimpan warehouse transaction barang bagus");
            }

            $this->warehouse_transaction_rusak_id = $wh_rusak->id;
            if (!$this->save()) {
                throw new ErrorException("Gagal menyimpan warehouse transaction");
            }
        }
    }

    public function removeWarehouseTransaction()
    {
        if ($this->bagusWarehouseTransaction) $this->bagusWarehouseTransaction->delete();
        if ($this->warehouseTransactionRusak) $this->warehouseTransactionRusak->delete();
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    /**
     * Gets query for [[SupplierRetur]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSupplierRetur()
    {
        return $this->hasOne(SupplierRetur::class, ['id' => 'supplier_retur_id']);
    }

    /**
     * Gets query for [[UpdatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    public function getGudang()
    {
        return $this->hasOne(Gudang::class, ['id' => 'gudang_id']);
    }

    public function getBatch()
    {
        return $this->hasOne(Batch::class, ['id' => 'batch_id']);
    }

    public function getBagusWarehouseTransaction()
    {
        return $this->hasOne(WarehouseTransaction::class, ['id' => 'bagus_warehouse_transaction_id']);
    }
    public function getWarehouseTransactionRusak()
    {
        return $this->hasOne(WarehouseTransactionRusak::class, ['id' => 'warehouse_transaction_rusak_id']);
    }
}
