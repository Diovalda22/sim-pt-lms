<?php

namespace app\models;

use Yii;
use yii\base\ErrorException;

/**
 * This is the model class for table "penerimaan_barang_product".
 *
 * @property int $id
 * @property int $penerimaan_barang_id
 * @property int $purchase_order_item_id
 * @property int $faktur_pembelian_item_id
 * @property int $product_id
 * @property int|null $qty_purchase_order
 * @property int|null $qty_faktur
 * @property int|null $qty_diterima
 * @property int|null $qty_sisa
 * @property string|null $note
 * @property string|null $serial_number
 * @property string|null $no_izin_edar
 * @property string|null $expired_date
 * @property string|null $tanggal_produksi
 * @property int|null $warehouse_transaction_id
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $batch_id
 *
 * @property PenerimaanBarang $penerimaanBarang
 * @property PurchaseOrderItem $purchaseOrderItem
 * @property FakturPembelianItem $fakturPembelianItem
 * @property Product $product
 * @property Batch $batch
 * @property WarehouseTransaction $warehouseTransaction
 */
class PenerimaanBarangProduct extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'penerimaan_barang_product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['penerimaan_barang_id', 'product_id'], 'required'],
            [['penerimaan_barang_id', 'purchase_order_item_id',
                'product_id', 'warehouse_transaction_id',
                'created_by', 'updated_by', 'batch_id', 'faktur_pembelian_item_id'], 'integer'],
            [['note', 'serial_number'], 'string'],
            [['qty_faktur', 'qty_purchase_order', 'qty_diterima', 'qty_sisa', ], 'number'],
            [['created_at', 'updated_at', 'expired_date', 'serial_number', 'tanggal_produksi', 'no_izin_edar'], 'safe'],
            [['penerimaan_barang_id'], 'exist', 'skipOnError' => true, 'targetClass' => PenerimaanBarang::class, 'targetAttribute' => ['penerimaan_barang_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
            [['warehouse_transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => WarehouseTransaction::class, 'targetAttribute' => ['warehouse_transaction_id' => 'id']],
            [['batch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Batch::class, 'targetAttribute' => ['batch_id' => 'id']],
            [['purchase_order_item_id'], 'exist', 'skipOnError' => true, 'targetClass' => PurchaseOrderItem::class, 'targetAttribute' => ['purchase_order_item_id' => 'id']],
            [['faktur_pembelian_item_id'], 'exist', 'skipOnError' => true, 'targetClass' => FakturPembelianItem::class, 'targetAttribute' => ['faktur_pembelian_item_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'penerimaan_barang_id' => 'Penerimaan Barang',
            'faktur_pembelian_item_id' => 'Faktur Pembelian item',
            'purchase_order_item_id' => 'Purchase Order Item',
            'product_id' => 'Product',
            'qty_purchase_order' => 'Qty Purchase Oder',
            'qty_faktur' => 'Qty Faktur',
            'qty_diterima' => 'Qty Diterima',
            'qty_sisa' => 'Qty Sisa',
            'note' => 'Note',
            'serial_number' => 'Serial Number/Lot',
            'no_izin_edar' => 'No. Izin Edar',
            'tanggal_produksi' => 'Tanggal Produksi',
            'expired_date' => 'Expired Date',
            'warehouse_transaction_id' => 'Warehouse Transaction',
            'batch_id' => 'Batch',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    public function generateWarehouseTransaction()
    {
        $wt = $this->warehouseTransaction;
        if (!$wt) {
            $wt = new WarehouseTransaction();
        }
//        $batch = Batch::find()
//            ->where([
//                'product_id'=>$this->product_id,
//                'gudang_id'=>$this->penerimaanBarang->gudang_id,
//                'date'=>$this->penerimaanBarang->date
//            ])->one();

        $batch = $this->batch;

        if (!$batch) {
            $batch = new Batch();
        }
        $batch->product_id = $this->product_id;
        $batch->gudang_id = $this->penerimaanBarang->gudang_id;
        $batch->date = $this->penerimaanBarang->date;
        $batch->serial_number = $this->serial_number;
        $batch->no_izin_edar = $this->no_izin_edar;
        $batch->tanggal_produksi = $this->tanggal_produksi;
        $batch->expired_date = $this->expired_date;
        $batch->supplier_id = $this->penerimaanBarang->contact_id;
        if ($this->fakturPembelianItem) {
            $batch->harga_beli = $this->fakturPembelianItem->price;
        }

        $batch->save();
        $this->batch_id = $batch->id;

        $wt->date = $this->penerimaanBarang->date;
        $wt->product_id = $this->product_id;
        $wt->gudang_id = $this->penerimaanBarang->gudang_id;
        $wt->batch_id = $batch->id;
        $wt->type = WarehouseTransaction::TYPE_DEBIT;
        $wt->qty = $this->qty_diterima;
        $wt->note = "Ref. Penerimaan Barang : " . $this->penerimaanBarang->no;

        if ($wt->save()) {
            $this->warehouse_transaction_id = $wt->id;
            $this->save();
        }

    }

    /**
     * Gets query for [[PenerimaanBarang]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPenerimaanBarang()
    {
        return $this->hasOne(PenerimaanBarang::class, ['id' => 'penerimaan_barang_id']);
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
     * Gets query for [[Product]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBatch()
    {
        return $this->hasOne(Batch::class, ['id' => 'batch_id']);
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

    /**
     * Gets query for [[PurchaseOrderItem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrderItem()
    {
        return $this->hasOne(PurchaseOrderItem::class, ['id' => 'purchase_order_item_id']);
    }
    public function getFakturPembelianItem()
    {
        return $this->hasOne(FakturPembelianItem::class, ['id' => 'faktur_pembelian_item_id']);
    }
}
