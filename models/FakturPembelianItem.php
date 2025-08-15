<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "faktur_pembelian_item".
 *
 * @property int $id
 * @property int $faktur_pembelian_id
 * @property int|null $purchase_order_item_id
 * @property int $product_id
 * @property string|null $text
 * @property float|null $qty
 * @property float|null $price
 * @property float|null $discount
 * @property float|null $price_after_discount
 * @property float|null $total
 *
 * @property FakturPembelian $fakturPembelian
 * @property Product $product
 * @property PurchaseOrderItem $purchaseOrderItem
 */
class FakturPembelianItem extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'faktur_pembelian_item';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['faktur_pembelian_id', 'product_id'], 'required'],
            [['faktur_pembelian_id', 'purchase_order_item_id', 'product_id'], 'integer'],
            [['text'], 'string'],
            [['qty', 'price', 'discount', 'price_after_discount', 'total'], 'number'],
            [['faktur_pembelian_id'], 'exist', 'skipOnError' => true, 'targetClass' => FakturPembelian::class, 'targetAttribute' => ['faktur_pembelian_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
            [['purchase_order_item_id'], 'exist', 'skipOnError' => true, 'targetClass' => PurchaseOrderItem::class, 'targetAttribute' => ['purchase_order_item_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'faktur_pembelian_id' => 'Faktur Pembelian ID',
            'purchase_order_item_id' => 'Purchase Order Item ID',
            'product_id' => 'Product ID',
            'text' => 'Text',
            'qty' => 'Qty',
            'price' => 'Price',
            'discount' => 'Discount',
            'price_after_discount' => 'Price After Discount',
            'total' => 'Total',
        ];
    }

    public function calculateTotal()
    {
        if(empty($this->discount)) $this->discount = 0;
        if(empty($this->price))  $this->price = 0;
        if(empty($this->qty))  $this->qty = 0;

        $this->price_after_discount = $this->price - ($this->price * ($this->discount ?: 0) / 100);
        $this->total = $this->price_after_discount * $this->qty;
    }

    /**
     * Gets query for [[FakturPembelian]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFakturPembelian()
    {
        return $this->hasOne(FakturPembelian::class, ['id' => 'faktur_pembelian_id']);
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
     * Gets query for [[PurchaseOrderItem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrderItem()
    {
        return $this->hasOne(PurchaseOrderItem::class, ['id' => 'purchase_order_item_id']);
    }
}
