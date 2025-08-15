<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "stock_opname_wh_transaction".
 *
 * @property int $id
 * @property int $stock_opname_id
 * @property int $stock_opname_product_id
 * @property int $warehouse_transaction_id
 *
 * @property StockOpname $stockOpname
 * @property StockOpnameProduct $stockOpnameProduct
 * @property WarehouseTransaction $warehouseTransaction
 */
class StockOpnameWhTransaction extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'stock_opname_wh_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['stock_opname_id', 'stock_opname_product_id', 'warehouse_transaction_id'], 'required'],
            [['stock_opname_id', 'stock_opname_product_id', 'warehouse_transaction_id'], 'integer'],
            [['stock_opname_id'], 'exist', 'skipOnError' => true, 'targetClass' => StockOpname::class, 'targetAttribute' => ['stock_opname_id' => 'id']],
            [['stock_opname_product_id'], 'exist', 'skipOnError' => true, 'targetClass' => StockOpnameProduct::class, 'targetAttribute' => ['stock_opname_product_id' => 'id']],
            [['warehouse_transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => WarehouseTransaction::class, 'targetAttribute' => ['warehouse_transaction_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'stock_opname_id' => 'Stock Opname ID',
            'stock_opname_product_id' => 'Stock Opname Product ID',
            'warehouse_transaction_id' => 'Warehouse Transaction ID',
        ];
    }

    /**
     * Gets query for [[StockOpname]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStockOpname()
    {
        return $this->hasOne(StockOpname::class, ['id' => 'stock_opname_id']);
    }

    /**
     * Gets query for [[StockOpnameProduct]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStockOpnameProduct()
    {
        return $this->hasOne(StockOpnameProduct::class, ['id' => 'stock_opname_product_id']);
    }

    /**
     * Gets query for [[WarehouseTransaction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWarehouseTransaction()
    {
        return $this->hasOne(WarehouseTransaction::class, ['id' => 'warehouse_transaction_id']);
    }
}
