<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "product_harga_grosir".
 *
 * @property int $id
 * @property int $product_id
 * @property int|null $min_quantity
 * @property int|null $max_quantity
 * @property float|null $price
 *
 * @property Product $product
 */
class ProductHargaGrosir extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_harga_grosir';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'min_quantity', 'price'], 'required'],
            [['product_id', 'min_quantity', 'max_quantity'], 'integer'],
            [['price'], 'number'],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::className(), 'targetAttribute' => ['product_id' => 'id']],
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
            'min_quantity' => 'Min Quantity',
            'max_quantity' => 'Max Quantity',
            'price' => 'Price',
        ];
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
}
