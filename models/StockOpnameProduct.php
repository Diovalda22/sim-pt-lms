<?php

namespace app\models;

use Yii;
use yii\base\ErrorException;

/**
 * This is the model class for table "stock_opname_product".
 *
 * @property int $id
 * @property int $stock_opname_id
 * @property int $product_id
 * @property int $batch_id
 * @property float|null $system_stock
 * @property float|null $actual_stock
 * @property float|null $diff
 * @property float|null $adjust_stock
 * @property int $is_batch_archived
 *
 * @property Batch $batch
 * @property Product $product
 * @property StockOpname $stockOpname
 * @property StockOpnameWhTransaction[] $stockOpnameWhTransactions
 */
class StockOpnameProduct extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'stock_opname_product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'batch_id', 'stock_opname_id'], 'required'],
            [['product_id', 'batch_id', 'stock_opname_id', 'is_batch_archived'], 'integer'],
            [['system_stock', 'actual_stock', 'diff', 'adjust_stock'], 'number'],
            [['system_stock', 'actual_stock', 'diff', 'adjust_stock'], 'default', 'value' => 0],
            [['stock_opname_id'], 'exist', 'skipOnError' => true, 'targetClass' => StockOpname::class, 'targetAttribute' => ['stock_opname_id' => 'id']],
            [['batch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Batch::class, 'targetAttribute' => ['batch_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_id' => 'Product ID',
            'batch_id' => 'Batch ID',
            'system_stock' => 'System Stock',
            'actual_stock' => 'Actual Stock',
            'diff' => 'Diff',
            'adjust_stock' => 'Adjust Stock',
        ];
    }

    public function updateAdjustStock()
    {
        $in = (float) WarehouseTransaction::find()
            ->leftJoin('stock_opname_wh_transaction', 'warehouse_transaction.id = warehouse_transaction_id')
            ->where([
                'type' => [
                    WarehouseTransaction::TYPE_DEBIT
                ],
                'stock_opname_product_id'=>$this->id
            ])->sum('qty');

        $out = (float) WarehouseTransaction::find()
            ->leftJoin('stock_opname_wh_transaction', 'warehouse_transaction.id = warehouse_transaction_id')
            ->where([
                'type' => [
                    WarehouseTransaction::TYPE_CREDIT,
                    WarehouseTransaction::TYPE_HILANG,
                    WarehouseTransaction::TYPE_RUSAK,
                ],
                'stock_opname_product_id'=>$this->id
            ])->sum('qty');

        $this->adjust_stock = $in - $out;
        if(!$this->save()){
            throw new ErrorException("Gagal menyimpan adjust stock");
        }
    }

    public function isBalance(){
        if ($this->diff == 0 && $this->adjust_stock == 0) {
            return true;
        }

        if ($this->diff != 0 && ($this->adjust_stock + $this->system_stock) == $this->actual_stock) {
            return  true;
        }

        return false;
    }

    /**
     * Gets query for [[Batch]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBatch()
    {
        return $this->hasOne(Batch::class, ['id' => 'batch_id']);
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

    public function getStockOpname()
    {
        return $this->hasOne(StockOpname::class, ['id' => 'stock_opname_id']);
    }

    /**
     * Gets query for [[StockOpnameWhTransactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStockOpnameWhTransactions()
    {
        return $this->hasMany(StockOpnameWhTransaction::class, ['stock_opname_product_id' => 'id']);
    }
}
