<?php

namespace app\models;

use Error;
use Yii;
use yii\base\ErrorException;

/**
 * This is the model class for table "purchases_items".
 *
 * @property int $id
 * @property int $purchase_order_id
 * @property int|null $type
 * @property int|null $product_id
 * @property string|null $text
 * @property float|null $qty
 * @property float|null $price
 * @property float|null $discount
 * @property float|null $price_after_discount
 * @property float|null $total
 *
 * @property Product $product
 * @property PurchaseOrder $purchaseOrder
 */
class PurchaseOrderItem extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'purchase_order_item';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['purchase_order_id', 'product_id', 'price', 'qty', 'total'], 'required'],
            [['purchase_order_id', 'type', 'product_id'], 'integer'],
            [['text'], 'string'],
            [['qty', 'price', 'total', 'discount', 'price_after_discount'], 'number'],
            [['product_id'],
                'exist',
                'skipOnError'     => true,
                'targetClass'     => Product::className(),
                'targetAttribute' => ['product_id' => 'id']],
            [['purchase_order_id'],
                'exist',
                'skipOnError'     => true,
                'targetClass'     => PurchaseOrder::className(),
                'targetAttribute' => ['purchase_order_id' => 'id']],
        ];
    }


    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id'                       => 'ID',
            'purchase_order_id'             => 'Purchase Order',
            'type'                     => 'Type',
            'product_id'               => 'Product',
            'text'                     => 'Text',
            'qty'                      => 'Qty',
            'price'                => 'Price',
            'total'                    => 'Total',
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
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'product_id']);
    }

    /**
     * Gets query for [[PurchaseOrder]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::className(), ['id' => 'purchase_order_id']);
    }

}
