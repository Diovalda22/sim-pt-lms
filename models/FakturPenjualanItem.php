<?php

namespace app\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "faktur_penjualan_item".
 *
 * @property int $id
 * @property int $faktur_penjualan_id
 * @property int $product_id
 * @property int|null $qty
 * @property float|null $price
 * @property float|null $price_after_discount
 * @property float|null $amount
 * @property float|null $discount_percent
 * @property float|null $discount_total
 * @property float|null $harga_beli
 * @property float|null $hpp
 * @property float|null $laba_kotor
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property FakturPenjualan $fakturPenjualan
 * @property Product $product
 */
class FakturPenjualanItem extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'faktur_penjualan_item';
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
            [['faktur_penjualan_id', 'product_id',], 'required'],
            [['faktur_penjualan_id', 'product_id', 'created_by', 'updated_by'], 'integer'],
            [['price', 'price_after_discount', 'amount', 'harga_beli', 'hpp', 'laba_kotor', 'discount_percent', 'discount_total',  'qty'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['faktur_penjualan_id'], 'exist', 'skipOnError' => true, 'targetClass' => FakturPenjualan::class, 'targetAttribute' => ['faktur_penjualan_id' => 'id']],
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
            'faktur_penjualan_id' => 'Faktur Penjualan ID',
            'product_id' => 'Product ID',
            'qty' => 'Qty',
            'price' => 'Price',
            'amount' => 'Amount',
            'harga_beli' => 'Harga Beli',
            'hpp' => 'HPP',
            'laba_kotor' => 'Laba Kotor',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    public function getFullname()
    {
        return $this->product->fullname . ' - Qty: ' . $this->qty . ' - @' . Yii::$app->formatter->asCurrency($this->price_after_discount);
    }

    public function beforeSave($insert)
    {
        $this->price = (float) $this->price;
        $this->discount_percent = (float) $this->discount_percent;

        // Calculate Amount
        $this->discount_total  = $this->price * $this->discount_percent / 100;
        $this->price_after_discount  =  $this->price - $this->discount_total;
        $this->amount = $this->price_after_discount * $this->qty;


        // harga beli
        $product = Product::findOne($this->product_id);
        if ($product) {
            $this->harga_beli = $product->buy_price;
            $this->hpp = $this->qty * $this->harga_beli;
            $this->laba_kotor = $this->amount - $this->hpp;
        }
        return parent::beforeSave($insert);
    }


    /**
     * Gets query for [[FakturPenjualan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFakturPenjualan()
    {
        return $this->hasOne(FakturPenjualan::class, ['id' => 'faktur_penjualan_id']);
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
}
