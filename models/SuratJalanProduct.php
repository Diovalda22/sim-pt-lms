<?php

namespace app\models;

use Yii;
use yii\base\ErrorException;

/**
 * This is the model class for table "surat_jalan_product".
 *
 * @property int $id
 * @property int $surat_jalan_id
 * @property int $product_id
 * @property int|null $gudang_id
 * @property int|null $batch_id
 * @property int|null $qty_faktur_penjualan
 * @property int|null $qty_dikirim
 * @property int|null $qty_diterima
 * @property int|null $qty_sisa
 * @property int|null $harga_beli
 * @property int|null $price
 * @property int|null $discount_percent
 * @property int|null $discount_total
 * @property int|null $price_after_discount
 * @property int|null $amount
 * @property string|null $note
 * @property int|null $faktur_penjualan_item_id
 * @property int|null $warehouse_transaction_id
 * @property int|null $is_tampil_izin_edar
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property Product $product
 * @property Gudang $gudang
 * @property Batch $batch
 * @property SuratJalan $suratJalan
 * @property FakturPenjualanItem $fakturPenjualanItem
 * @property WarehouseTransaction $warehouseTransaction
 */
class SuratJalanProduct extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'surat_jalan_product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['surat_jalan_id', 'product_id'], 'required'],
            [[
                'surat_jalan_id', 'faktur_penjualan_item_id', 'product_id',
                'warehouse_transaction_id', 'created_by', 'updated_by',
                'gudang_id', 'batch_id', 'is_tampil_izin_edar'
            ], 'integer'],
            [[
                'harga_beli', 'price', 'discount_percent' , 'discount_total', 'price_after_discount', 'amount',
                'qty_faktur_penjualan', 'qty_diterima', 'qty_sisa','qty_dikirim',
                ], 'number'],
            [['note'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
            [['surat_jalan_id'], 'exist', 'skipOnError' => true, 'targetClass' => SuratJalan::class, 'targetAttribute' => ['surat_jalan_id' => 'id']],
            [['warehouse_transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => WarehouseTransaction::class, 'targetAttribute' => ['warehouse_transaction_id' => 'id']],
            [['gudang_id'], 'exist', 'skipOnError' => true, 'targetClass' => Gudang::class, 'targetAttribute' => ['gudang_id' => 'id']],
            [['batch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Batch::class, 'targetAttribute' => ['batch_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'surat_jalan_id' => 'Surat Jalan',
            'product_id' => 'Product',
            'gudang_id' => 'Gudang',
            'batch_id' => 'Batch',
            'qty_faktur_penjualan' => 'Qty Faktur Penjualan',
            'qty_dikirim' => 'Qty Dikirim',
            'qty_diterima' => 'Qty Diterima',
            'qty_sisa' => 'Qty Sisa',
            'note' => 'Note',
            'warehouse_transaction_id' => 'Warehouse Transaction ID',
            'is_tampil_izin_edar' => 'Apakah tampil izin edar?',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }


    public function generateWarehouseTransaction()
    {
        $batch = $this->batch;
        if (!$batch) {
            throw new ErrorException("Batch belum dipilih");
        }

        $wt = $this->warehouseTransaction;
        if (!$wt) {
            $wt = new WarehouseTransaction();
        }

        $wt->date = $this->suratJalan->date;
        $wt->product_id = $this->product_id;
        $wt->gudang_id = $batch->gudang_id;
        $wt->batch_id = $batch->id;
        $wt->type = WarehouseTransaction::TYPE_CREDIT;
        $wt->qty = $this->qty_diterima;
        $wt->note = "Ref. Surat Jalan : " . $this->suratJalan->no;

        if ($wt->save()) {
            $this->warehouse_transaction_id = $wt->id;
            $this->save();
        }
    }

    public function calculateAmount(){
        $this->discount_total = $this->price * $this->discount_percent / 100;
        $this->price_after_discount = $this->price - $this->discount_total;
        $this->amount = $this->price_after_discount * $this->qty_dikirim;
    }

    public function getProductPrice(){
        if($this->fakturPenjualanItem){
            return $this->fakturPenjualanItem->price;
        }
        return $this->price;
    }
    public function  getProductDiscount(){
        if($this->fakturPenjualanItem){
            return $this->fakturPenjualanItem->discount_percent;
        }
        return $this->discount_percent;
    }

    public function  getProductAmount(){
        if($this->fakturPenjualanItem){
            return $this->fakturPenjualanItem->amount;
        }
        return $this->amount;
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
     * Gets query for [[SuratJalan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSuratJalan()
    {
        return $this->hasOne(SuratJalan::class, ['id' => 'surat_jalan_id']);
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
    public function getFakturPenjualanItem()
    {
        return $this->hasOne(FakturPenjualanItem::class, ['id' => 'faktur_penjualan_item_id']);
    }

    public function getGudang()
    {
        return $this->hasOne(Gudang::class, ['id' => 'gudang_id']);
    }
    public function getBatch()
    {
        return $this->hasOne(Batch::class, ['id' => 'batch_id']);
    }
}
