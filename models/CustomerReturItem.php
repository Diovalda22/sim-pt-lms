<?php

namespace app\models;

use Yii;
use yii\base\ErrorException;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\web\NotFoundHttpException;

/**
 * This is the model class for table "customer_retur_item".
 *
 * @property int $id
 * @property int $faktur_penjualan_item_id
 * @property int $product_id
 * @property float|null $qty_bagus
 * @property float|null $qty_rusak
 * @property string|null $catatan
 * @property int|null $jenis_retur
 * @property int|null $ganti_product_id
 * @property float|null $ganti_qty
 * @property float|null $ganti_tunai
 * @property int|null $bagus_warehouse_transaction_id
 * @property int|null $rusak_warehouse_transaction_id
 * @property int|null $ganti_warehouse_transaction_id
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $customer_retur_id
 * @property int $ganti_gudang_id
 * @property int $ganti_batch_id
 *
 * @property WarehouseTransaction $bagusWarehouseTransaction
 * @property User $createdBy
 * @property User $createdBy0
 * @property CustomerRetur $customerRetur
 * @property FakturPenjualanItem $fakturPenjualanItem
 * @property Product $gantiProduct
 * @property WarehouseTransaction $gantiWarehouseTransaction
 * @property Product $product
 * @property Gudang $gantiGudang
 * @property Batch $gantiBatch
 * @property WarehouseTransaction $rusakWarehouseTransaction
 */
class CustomerReturItem extends \yii\db\ActiveRecord
{
    const JENIS_RETUR_BARANG = 0;
    const JENIS_RETUR_TUNAI = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'customer_retur_item';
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
            [['customer_retur_id', 'jenis_retur', 'qty_bagus', 'qty_rusak', 'faktur_penjualan_item_id'], 'required'],
            [['ganti_gudang_id', 'ganti_batch_id', 'ganti_product_id', 'ganti_qty'], 'required', 'when' => function ($model) {
                /* @var $model CustomerReturItem */
                return $model->jenis_retur == self::JENIS_RETUR_BARANG;
            }, 'whenClient' => "function (attribute, value) {
                const el = document.getElementById('customerreturitem-jenis_retur');
                return el && el.value == 0;
            }"],
            [['ganti_tunai'], 'required', 'when' => function ($model) {
                /* @var $model CustomerReturItem */
                return $model->jenis_retur == self::JENIS_RETUR_TUNAI;
            }, 'whenClient' => "function (attribute, value) {
                const el = document.getElementById('customerreturitem-jenis_retur');
                return el && el.value == 1;
            }"],
            [['faktur_penjualan_item_id', 'product_id', 'jenis_retur', 'ganti_product_id', 'bagus_warehouse_transaction_id', 'rusak_warehouse_transaction_id', 'ganti_warehouse_transaction_id', 'created_by', 'updated_by', 'customer_retur_id'], 'integer'],
            [['qty_bagus', 'qty_rusak', 'ganti_qty', 'ganti_tunai'], 'number'],
            [['created_at', 'updated_at', 'catatan'], 'safe'],
            [['bagus_warehouse_transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => WarehouseTransaction::class, 'targetAttribute' => ['bagus_warehouse_transaction_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['customer_retur_id'], 'exist', 'skipOnError' => true, 'targetClass' => CustomerRetur::class, 'targetAttribute' => ['customer_retur_id' => 'id']],
            [['faktur_penjualan_item_id'], 'exist', 'skipOnError' => true, 'targetClass' => FakturPenjualanItem::class, 'targetAttribute' => ['faktur_penjualan_item_id' => 'id']],
            [['ganti_product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['ganti_product_id' => 'id']],
            [['ganti_warehouse_transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => WarehouseTransaction::class, 'targetAttribute' => ['ganti_warehouse_transaction_id' => 'id']],
            [['product_id'], 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
            [['rusak_warehouse_transaction_id'], 'exist', 'skipOnError' => true, 'targetClass' => WarehouseTransaction::class, 'targetAttribute' => ['rusak_warehouse_transaction_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['ganti_gudang_id'], 'exist', 'skipOnError' => true, 'targetClass' => Gudang::class, 'targetAttribute' => ['ganti_gudang_id' => 'id']],
            [['ganti_batch_id'], 'exist', 'skipOnError' => true, 'targetClass' => Batch::class, 'targetAttribute' => ['ganti_batch_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'faktur_penjualan_item_id' => 'Faktur Penjualan Item',
            'product_id' => 'Product',
            'qty_bagus' => 'Qty Bagus',
            'qty_rusak' => 'Qty Rusak',
            'catatan' => 'Catatan',
            'jenis_retur' => 'Jenis Retur',
            'ganti_product_id' => 'Product Pengganti',
            'ganti_qty' => 'Qty. Ganti',
            'ganti_tunai' => 'Ganti Tunai',
            'bagus_warehouse_transaction_id' => 'Bagus Warehouse Transaction ID',
            'rusak_warehouse_transaction_id' => 'Rusak Warehouse Transaction ID',
            'ganti_warehouse_transaction_id' => 'Ganti Warehouse Transaction ID',
            'ganti_batch_id' => 'Batch',
            'ganti_gudang_id' => 'Gudang',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'customer_retur_id' => 'Customer Retur',
        ];
    }

    public function beforeValidate()
    {
        if ($this->product_id == null) {
            $fitem = FakturPenjualanItem::findOne($this->faktur_penjualan_item_id);
            if ($fitem) {
                $this->product_id = $fitem->product_id;
            }
        }
        return parent::beforeValidate();
    }

    public static function getJenisList()
    {
        return [
            self::JENIS_RETUR_BARANG => 'Barang',
            self::JENIS_RETUR_TUNAI => 'Uang Tunai'
        ];
    }

    public function afterSave($insert, $changedAttributes)
    {
        $this->customerRetur->calculateAmount();
        $this->customerRetur->save();
        parent::afterSave($insert, $changedAttributes);
    }

    public function getProductAmount(){
        if($this->jenis_retur ==self::JENIS_RETUR_TUNAI){
            return 0;
        }
        return $this->fakturPenjualanItem->price_after_discount * $this->ganti_qty;
    }
    public function getTunaiAmount(){
        if($this->jenis_retur ==self::JENIS_RETUR_BARANG){
            return 0;
        }
        return $this->ganti_tunai;
    }
    public function getReturAmount(){
        return ($this->fakturPenjualanItem->price_after_discount * $this->qty_bagus) + ($this->fakturPenjualanItem->price_after_discount * $this->qty_rusak);
    }

    public function generateTransaction()
    {
        // QTY Bagus
        if ($this->qty_bagus > 0) {
            $wh_bagus = $this->bagusWarehouseTransaction;
            if (!$wh_bagus) {
                $wh_bagus = new WarehouseTransaction();
            }
            $wh_bagus->date = $this->customerRetur->date;
            $wh_bagus->type = WarehouseTransaction::TYPE_DEBIT;
            $wh_bagus->product_id = $this->product_id;
            $wh_bagus->gudang_id = $this->fakturPenjualanItem->gudang_id;
            $wh_bagus->batch_id = $this->fakturPenjualanItem->batch_id;
            $wh_bagus->qty = $this->qty_bagus;
            $wh_bagus->note = "Retur Barang Bagus, Customer Retur : " . $this->customerRetur->no;
            if (!$wh_bagus->save()) {
                throw new ErrorException("Gagal menyimpan generate transaksi gudang retur");
            }

            $this->bagus_warehouse_transaction_id = $wh_bagus->id;
        } else {
            // Jika qty 0 && terdapat wh, maka delete
            if ($this->bagusWarehouseTransaction) {
                $this->bagusWarehouseTransaction->delete();
            }
        }


        // QTY Rusak
        if ($this->qty_rusak > 0) {
            $wh_rusak = $this->rusakWarehouseTransaction;
            if (!$wh_rusak) {
                $wh_rusak = new WarehouseTransaction();
            }
            $wh_rusak->date = $this->customerRetur->date;
            $wh_rusak->type = WarehouseTransaction::TYPE_RUSAK;
            $wh_rusak->product_id = $this->product_id;
            $wh_rusak->gudang_id = $this->fakturPenjualanItem->gudang_id;
            $wh_rusak->batch_id = $this->fakturPenjualanItem->batch_id;
            $wh_rusak->qty = $this->qty_rusak;
            $wh_rusak->note = "Retur Barang Rusak, Customer Retur : " . $this->customerRetur->no;
            if (!$wh_rusak->save()) {
                throw new ErrorException("Gagal menyimpan generate transaksi gudang retur");
            }

            $this->rusak_warehouse_transaction_id = $wh_rusak->id;
        } else {
            // Jika qty 0 && terdapat wh, maka delete
            if ($this->rusakWarehouseTransaction) {
                $this->rusakWarehouseTransaction->delete();
            }
        }
        // QTY Ganti
        if ($this->ganti_qty > 0) {
            $wh_ganti = $this->rusakWarehouseTransaction;
            if (!$wh_ganti) {
                $wh_ganti = new WarehouseTransaction();
            }
            $wh_ganti->date = $this->customerRetur->date;
            $wh_ganti->type = WarehouseTransaction::TYPE_CREDIT;
            $wh_ganti->product_id = $this->ganti_product_id;
            $wh_ganti->gudang_id = $this->ganti_gudang_id;
            $wh_ganti->batch_id = $this->ganti_batch_id;
            $wh_ganti->qty = $this->ganti_qty;
            $wh_ganti->note = "Ganti Barang, Customer Retur : " . $this->customerRetur->no;
            if (!$wh_ganti->save()) {
                throw new ErrorException("Gagal menyimpan generate transaksi gudang retur");
            }

            $this->ganti_warehouse_transaction_id = $wh_ganti->id;
        } else {
            // Jika qty 0 && terdapat wh, maka delete
            if ($this->gantiWarehouseTransaction) {
                $this->gantiWarehouseTransaction->delete();
            }
        }

        if(!$this->save()){
            throw new ErrorException("Gagal menyimpan perubahan");
        }
    }

    public function removeTransaction()
    {
        // delete WH
        if ($this->bagusWarehouseTransaction)
            $this->bagusWarehouseTransaction->delete();

        if ($this->rusakWarehouseTransaction)
            $this->rusakWarehouseTransaction->delete();

        if ($this->gantiWarehouseTransaction)
            $this->gantiWarehouseTransaction->delete();
    }

    /**
     * Gets query for [[BagusWarehouseTransaction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBagusWarehouseTransaction()
    {
        return $this->hasOne(WarehouseTransaction::class, ['id' => 'bagus_warehouse_transaction_id']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[CreatedBy0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy0()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[CustomerRetur]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerRetur()
    {
        return $this->hasOne(CustomerRetur::class, ['id' => 'customer_retur_id']);
    }

    /**
     * Gets query for [[FakturPenjualanItem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFakturPenjualanItem()
    {
        return $this->hasOne(FakturPenjualanItem::class, ['id' => 'faktur_penjualan_item_id']);
    }

    /**
     * Gets query for [[GantiProduct]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGantiProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'ganti_product_id']);
    }

    /**
     * Gets query for [[GantiWarehouseTransaction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGantiWarehouseTransaction()
    {
        return $this->hasOne(WarehouseTransaction::class, ['id' => 'ganti_warehouse_transaction_id']);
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
     * Gets query for [[RusakWarehouseTransaction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRusakWarehouseTransaction()
    {
        return $this->hasOne(WarehouseTransaction::class, ['id' => 'rusak_warehouse_transaction_id']);
    }

    public function getGantiGudang()
    {
        return $this->hasOne(Gudang::class, ['id' => 'ganti_gudang_id']);
    }

    public function getGantiBatch()
    {
        return $this->hasOne(Batch::class, ['id' => 'ganti_batch_id']);
    }
}
