<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\web\BadRequestHttpException;

/**
 * This is the model class for table "product".
 *
 * @property int $id
 * @property string|null $sku
 * @property string|null $name
 * @property string|null $type
 * @property string|null $description
 * @property string|null $izin_edar
 * @property string|null $tanggal_terbit_izin_edar
 * @property string|null $tanggal_berlaku_izin_edar
 * @property string|null $pemilik_izin_edar
 * @property string|null $pabrik
 * @property string|null $cat
 * @property string|null $supplier
 * @property string|null $kemasan
 * @property int $isi_kemasan
 * @property float|null $sale_price
 * @property float|null $buy_price
 * @property int|null $product_category_id
 * @property int|null $unit_id
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int $is_locked
 *
 * @property ProductCategory $productCategory
 * @property Unit $unit
 * @property PurchaseOrderItem[] $purchasesItems
 * @property ProductHargaGrosir[] $productHargaGrosir
 * @property WarehouseTransaction[] $warehouseTransactions
 * @property Batch[] $batches
 */
class Product extends \yii\db\ActiveRecord
{
    const TYPE_PRODUCT = 0;
    const TYPE_SERVICE = 1;

    public $jml_penjualan;

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'sale_price', 'product_category_id', 'name', 'buy_price'], 'required'],
            ['sku', 'unique'],
            [['description', 'izin_edar', 'kemasan'], 'string'],
            [['sale_price', 'buy_price'], 'number'],
            [['product_category_id', 'type', 'is_locked', 'isi_kemasan'], 'integer'],
            [['type'], 'default', 'value' => self::TYPE_PRODUCT],
            [['created_at', 'updated_at', 'tanggal_terbit_izin_edar',
                'tanggal_berlaku_izin_edar'], 'safe'],
            [['sku', 'name', 'pabrik', 'pemilik_izin_edar', 'cat', 'supplier'], 'string', 'max' => 250],
            [['is_locked'], 'default', 'value' => 0],
            [['product_category_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => ProductCategory::className(),
                'targetAttribute' => ['product_category_id' => 'id']],
            [['unit_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Unit::className(),
                'targetAttribute' => ['unit_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sku' => 'SKU',
            'name' => 'Name',
            'izin_edar' => 'Izin Edar',
            'tanggal_terbit_izin_edar' => 'Tanggal Terbit NIE',
            'tanggal_berlaku_izin_edar' => 'Masa Berlaku NIE',
            'pemilik_izin_edar' => 'Pemilik NIE',
            'pabrik' => 'Pabrik',
            'cat' => 'CAT',
            'supplier' => 'Supplier',
            'kemasan' => 'Kemasan',
            'isi_kemasan' => 'Isi Kemasan',
            'type' => 'Type',
            'description' => 'Description',
            'sale_price' => 'Sale Price',
            'buy_price' => 'Buy Price',
            'product_category_id' => 'Product Category',
            'unit_id' => 'Unit',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function attributeHints()
    {
        return [
            'supplier'=>'Field ini hanya berisi catatan dan tidak merepresentasikan supplier yang sesungguh nya. Supplier akan di catat di setiap penerimaan barang.'
        ];
    }

    public function fields()
    {
        $fields = parent::fields();
        $fields['qty'] = function ($model) {
            return $model->getQty();
        };
        return $fields;
    }

    public function getFullname()
    {
        return $this->sku . ' - ' . $this->name;
    }
    public function getFullnamewithizinedar()
    {
        return $this->sku . ' - ' . $this->name.' - '.$this->izin_edar;
    }

    public function getQty(): float
    {
        return (float) $this->getBatches()->sum('qty');
    }

    public function getQtyByGudang($gudang_id): float
    {
        return (float)$this->getBatches()
            ->andWhere(['gudang_id' => $gudang_id])
            ->sum('qty');
    }

    public function getQtyRusakByGudang($gudang_id): float
    {
        $debit = WarehouseTransactionRusak::find()
            ->where(['type' => WarehouseTransactionRusak::TYPE_DEBIT, 'product_id' => $this->id, 'gudang_id' => $gudang_id])
            ->sum('qty');
        $credit = WarehouseTransactionRusak::find()
            ->where(['type' => WarehouseTransactionRusak::TYPE_CREDIT, 'product_id' => $this->id, 'gudang_id' => $gudang_id])
            ->sum('qty');

        return $debit - $credit;
    }

    public function getRealSku()
    {
        if (!empty($this->sku)) {
            return $this->sku;
        }

        return (str_pad($this->id, 8, "0", STR_PAD_LEFT));
    }

    public static function getTypeList()
    {
        return [
            self::TYPE_PRODUCT => 'Product',
            self::TYPE_SERVICE => 'Service'
        ];
    }

    public function getTypeString()
    {
        return self::getTypeList()[$this->type];
    }

    public function getSkuNameDanUnit()
    {
        return $this->sku . ' - ' . $this->name . ($this->unit ? ' - ' . $this->unit->name : '');
    }

    public function getPersediaan($gudang_id, $start = null, $end = null)
    {
        $stock_sebelum = 0;

        if (empty($start) || $start == null) {
            $start = '1990-01-01';
        } else {
            $stock_sebelum = $this->getPersediaan($gudang_id, null, $start);
        }


        if (empty($end)) {
            $end = date('Y-m-d');
        }


        $debit = $this->getArusMasuk($gudang_id, $start, $end);
        $credit = $this->getArusKeluar($gudang_id, $start, $end);

        return $stock_sebelum + ($debit - $credit);
    }

    public function getArusMasuk($gudang_id, $start, $end, $init_default = false)
    {
        if ($init_default) {
            if (empty($start)) {
                $start = '1990-01-01';
            }
            if (empty($end)) {
                $end = date('Y-m-d');
            }
        }
        return (float)WarehouseTransaction::find()
            ->where([
                'type' => WarehouseTransaction::TYPE_DEBIT,
                'product_id' => $this->id,
                'gudang_id' => $gudang_id,
            ])
            ->andWhere('date BETWEEN :d1 AND :d2', [
                ':d1' => $start,
                ':d2' => $end
            ])
            ->sum('qty');
    }

    public function getArusKeluar($gudang_id, $start, $end, $init_default = false)
    {
        if ($init_default) {
            if (empty($start)) {
                $start = '1990-01-01';
            }
            if (empty($end)) {
                $end = date('Y-m-d');
            }
        }
        return (float)WarehouseTransaction::find()
            ->where(['AND',
                ['IN',
                    'type',
                    [WarehouseTransaction::TYPE_CREDIT,
                        WarehouseTransaction::TYPE_RUSAK,
                        WarehouseTransaction::TYPE_HILANG]],
                ['product_id' => $this->id],
                'gudang_id' => $gudang_id,
            ])
            ->andWhere('date BETWEEN :d1 AND :d2', [
                ':d1' => $start,
                ':d2' => $end
            ])
            ->sum('qty');
    }

    public function getPersediaanRusak($gudang_id, $start, $end, $init_default = false)
    {
        if ($init_default) {
            if (empty($start)) {
                $start = '1990-01-01';
            }
            if (empty($end)) {
                $end = date('Y-m-d');
            }
        }
        return (float)WarehouseTransaction::find()
            ->where([
                'type' => WarehouseTransaction::TYPE_RUSAK,
                'product_id' => $this->id,
                'gudang_id'=>$gudang_id,
            ])
            ->andWhere('date BETWEEN :d1 AND :d2', [
                ':d1' => $start,
                ':d2' => $end
            ])
            ->sum('qty');
    }

    public function getPersediaanHilang($gudang_id, $start, $end, $init_default = false)
    {
        if ($init_default) {
            if (empty($start)) {
                $start = '1990-01-01';
            }
            if (empty($end)) {
                $end = date('Y-m-d');
            }
        }
        return (float)WarehouseTransaction::find()
            ->where([
                'type' => WarehouseTransaction::TYPE_HILANG,
                'product_id' => $this->id,
                'gudang_id'=>$gudang_id,
            ])
            ->andWhere('date BETWEEN :d1 AND :d2', [
                ':d1' => $start,
                ':d2' => $end
            ])
            ->sum('qty');
    }

    public function getBatches()
    {
        return $this->hasMany(Batch::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductCategory]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductCategory()
    {
        return $this->hasOne(ProductCategory::className(), ['id' => 'product_category_id']);
    }

    /**
     * Gets query for [[Unit]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUnit()
    {
        return $this->hasOne(Unit::className(), ['id' => 'unit_id']);
    }

    /**
     * Gets query for [[PurchaseOrderItem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPurchasesItems()
    {
        return $this->hasMany(PurchaseOrderItem::className(), ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductHargaGrosir]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductHargaGrosirs()
    {
        return $this->hasMany(ProductHargaGrosir::className(), ['product_id' => 'id']);
    }

    /**
     * Gets query for [[SalesItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItems()
    {
        return $this->hasMany(SalesItems::className(), ['product_id' => 'id']);
    }

    /**
     * Gets query for [[WarehouseTransactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWarehouseTransactions()
    {
        return $this->hasMany(WarehouseTransaction::className(), ['product_id' => 'id']);
    }

    public function  getLastPriceByCustomer($customer_id){
        // find last transactiom
        $fakturPenjualanItem = FakturPenjualanItem::find()
            ->leftJoin('faktur_penjualan', 'faktur_penjualan.id = faktur_penjualan_id')
            ->where([
                'faktur_penjualan.contact_id' => $customer_id,
                'faktur_penjualan_item.product_id'=>$this->id
            ])
            ->orderBy('faktur_penjualan.date DESC, faktur_penjualan.created_at DESC')
            ->one();

        /* @var $fakturPenjualanItem FakturPenjualanItem */
        if($fakturPenjualanItem){
            return $fakturPenjualanItem->price;
        }else{
            return $this->sale_price;
        }
    }

    public function  getLastBuyPriceBySupplier($supplier_id){
        // find last transactiom
        $fakturPembelianItem = FakturPembelianItem::find()
            ->leftJoin('faktur_pembelian', 'faktur_pembelian.id = faktur_pembelian_id')
            ->where([
                'faktur_pembelian.contact_id' => $supplier_id,
                'faktur_pembelian_item.product_id'=>$this->id
            ])
            ->orderBy('faktur_pembelian.date DESC, faktur_pembelian.created_at DESC')
            ->one();

        /* @var $fakturPembelianItem FakturPembelianItem */
        if($fakturPembelianItem){
            return $fakturPembelianItem->price;
        }else{
            return $this->buy_price;
        }
    }
}
