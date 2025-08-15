<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "batch".
 *
 * @property int $id
 * @property int $product_id
 * @property int $gudang_id
 * @property int|null $lokasi_id
 * @property string $date
 * @property string|null $no
 * @property string|null $serial_number
 * @property string|null $expired_date
 * @property string|null $tanggal_produksi
 * @property string|null $no_izin_edar
 * @property float|null $qty
 * @property float|null $harga_beli
 * @property int $is_archived
 * @property int|null $supplier_id
 * @property string|null $note
 *
 * @property Gudang $gudang
 * @property Lokasi $lokasi
 * @property Product $product
 * @property Contact $supplier
 * @property WarehouseTransaction[] $warehouseTransactions
 */
class Batch extends \yii\db\ActiveRecord
{
    public function behaviors()
    {
        return [
            [
                'class' => 'mdm\autonumber\Behavior',
                'attribute' => 'no', // required
                'value' => 'BATCH/' . date('Y/m') . '/?', // format auto number. '?' will be replaced with generated number
                'digit' => 4 // optional, default to null.
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'batch';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'gudang_id', 'date'], 'required'],
            [['product_id', 'gudang_id', 'lokasi_id', 'is_archived', 'supplier_id'], 'integer'],
            [['date', 'expired_date', 'note', 'serial_number', 'no_izin_edar', 'tanggal_produksi'], 'safe'],
            [['qty', 'harga_beli'], 'number'],
            [['qty'], 'default', 'value' => 0],
            [['no', 'serial_number'], 'string', 'max' => 100],
            [['no'], 'unique'],
            [['gudang_id'], 'exist', 'skipOnError' => true, 'targetClass' => Gudang::class, 'targetAttribute' => ['gudang_id' => 'id']],
            [['lokasi_id'], 'exist', 'skipOnError' => true, 'targetClass' => Lokasi::class, 'targetAttribute' => ['lokasi_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
            [['supplier_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contact::class, 'targetAttribute' => ['supplier_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_id' => 'Product',
            'gudang_id' => 'Gudang',
            'lokasi_id' => 'Lokasi',
            'supplier_id' => 'Supplier',
            'date' => 'Date',
            'no' => 'No',
            'serial_number' => 'Serial Number',
            'expired_date' => 'Expired Date',
            'tanggal_produksi' => 'Tanggal Produksi',
            'no_izin_edar' => 'No. Izin Edar',
            'qty' => 'Qty',
            'is_archived' => 'Terarsip?',
            'note' => 'Catatan',
        ];
    }

    public function beforeSave($insert)
    {
        if (empty($this->harga_beli)) {
            $product = Product::findOne($this->product_id);
            if ($product) {
                $this->harga_beli = $product->buy_price;
            }
        }
        return parent::beforeSave($insert);
    }

    public function getIsArchivedHtml()
    {
        if ($this->is_archived == 0) {
            return '<span class="badge bg-success">Belum di Arsip</span>';
        }
        if ($this->is_archived == 1) {
            return '<span class="badge bg-secondary">Batch Terarshipkan</span>';
        }
    }

    public function updateStock()
    {
        $stock_masuk = (float)WarehouseTransaction::find()->where(['batch_id' => $this->id, 'type' => [
            WarehouseTransaction::TYPE_DEBIT,
        ]])->sum('qty');
        $stock_keluar = (float)WarehouseTransaction::find()->where(['batch_id' => $this->id, 'type' => [
            WarehouseTransaction::TYPE_CREDIT,
            WarehouseTransaction::TYPE_HILANG,
            WarehouseTransaction::TYPE_RUSAK,
        ]])->sum('qty');


        $this->qty = $stock_masuk - $stock_keluar;
        $this->save(false);
    }

    public function getPersediaanBefore($date)
    {
        $stock_masuk = (float)WarehouseTransaction::find()->where(['batch_id' => $this->id, 'type' => [
            WarehouseTransaction::TYPE_DEBIT,
        ]])
            ->andWhere(['<=', 'date', $date])
            ->sum('qty');
        $stock_keluar = (float)WarehouseTransaction::find()->where(['batch_id' => $this->id, 'type' => [
            WarehouseTransaction::TYPE_CREDIT,
            WarehouseTransaction::TYPE_HILANG,
            WarehouseTransaction::TYPE_RUSAK,
        ]])
            ->andWhere(['<=', 'date', $date])
            ->sum('qty');

        return $stock_masuk - $stock_keluar;
    }

    public function getQtyExcept($id)
    {
        $stock_masuk = (float)WarehouseTransaction::find()->where(['batch_id' => $this->id, 'type' => [
            WarehouseTransaction::TYPE_DEBIT,
        ]])
            ->andWhere('id != :id', [':id' => $id])
            ->sum('qty');
        $stock_keluar = (float)WarehouseTransaction::find()->where(['batch_id' => $this->id, 'type' => [
            WarehouseTransaction::TYPE_CREDIT,
            WarehouseTransaction::TYPE_HILANG,
            WarehouseTransaction::TYPE_RUSAK,
        ]])
            ->andWhere('id != :id', [':id' => $id])
            ->sum('qty');


        return $stock_masuk - $stock_keluar;
    }

    public function getFullname()
    {
        $penerimaanBarangProduct = PenerimaanBarangProduct::find()->where(['batch_id'=>$this->id])->one();
        $supplier= '';
        /* @var $penerimaanBarangProduct PenerimaanBarangProduct */
        if($penerimaanBarangProduct){
            $supplier = $penerimaanBarangProduct->penerimaanBarang->contact->name;
        }
        return $this->no
            . ' - Exp date : ' . Yii::$app->formatter->asDate($this->expired_date)
            . ' - SN: '.$this->serial_number.' - '
            . $this->qty
            . ' ' . $this->product->unit->code
            . ($supplier ? ' - '.$supplier : '');
    }

    /**
     * Gets query for [[Gudang]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGudang()
    {
        return $this->hasOne(Gudang::class, ['id' => 'gudang_id']);
    }

    /**
     * Gets query for [[Lokasi]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLokasi()
    {
        return $this->hasOne(Lokasi::class, ['id' => 'lokasi_id']);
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
    public function getSupplier()
    {
        return $this->hasOne(Contact::class, ['id' => 'supplier_id']);
    }

    public function getWarehouseTransactions()
    {
        return $this->hasMany(WarehouseTransaction::class, ['batch_id' => 'id']);
    }


//    private $__supplier = null;
//    public function getSupplier()
//    {
//        if($this->__supplier) return $this->__supplier;
//
//        $penerimaan_barang_product = PenerimaanBarangProduct::find()
//            ->where(['batch_id'=>$this->id])
//            ->one();
//
//        if($penerimaan_barang_product){
//            /* @var $penerimaan_barang_product PenerimaanBarangProduct */
//            $this->__supplier = $penerimaan_barang_product->penerimaanBarang->contact;
//
//            return $this->__supplier;
//        }
//
//        return null;
//    }
}
