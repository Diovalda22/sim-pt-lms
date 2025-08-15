<?php

namespace app\models;

use Yii;
use yii\base\ErrorException;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "customer_retur".
 *
 * @property int $id
 * @property string $date
 * @property int $faktur_penjualan_id
 * @property string|null $no
 * @property float|null $retur_amount
 * @property float|null $ganti_amount_cash
 * @property float|null $ganti_amount_product
 * @property float|null $ganti_amount
 * @property int|null $jenis_pajak_id
 * @property float|null $tax_percent
 * @property float|null $tax_total
 * @property float|null $amount
 * @property int $contact_id
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $status
 * @property int|null $transaksi_kas_id
 * @property int|null $kas_id
 *
 * @property Contact $contact
 * @property User $createdBy
 * @property CustomerReturItem[] $customerReturItems
 * @property FakturPenjualan $fakturPenjualan
 * @property JenisPajak $jenisPajak
 * @property User $updatedBy
 * @property TransaksiKas $transaksiKas
 * @property Kas $kas
 */
class CustomerRetur extends \yii\db\ActiveRecord
{
    const STATUS_DRAFT = 0;
    const STATUS_PUBLISH = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'customer_retur';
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
            [
                'class' => 'mdm\autonumber\Behavior',
                'attribute' => 'no', // required
                'value' => 'CR/' . date('Y/m') . '/?', // format auto number. '?' will be replaced with generated number
                'digit' => 4 // optional, default to null.
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date', 'faktur_penjualan_id', 'contact_id'], 'required'],
            [['date', 'created_at', 'updated_at'], 'safe'],
            [['faktur_penjualan_id', 'jenis_pajak_id', 'contact_id', 'created_by', 'updated_by', 'status', 'transaksi_kas_id', 'kas_id'], 'integer'],
            [['retur_amount', 'ganti_amount_cash', 'ganti_amount_product', 'ganti_amount', 'tax_percent', 'tax_total', 'amount'], 'number'],
            [['no'], 'string', 'max' => 50],
            [['no'], 'unique'],
            [['status'], 'default', 'value' => self::STATUS_DRAFT],
            [['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contact::class, 'targetAttribute' => ['contact_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['faktur_penjualan_id'], 'exist', 'skipOnError' => true, 'targetClass' => FakturPenjualan::class, 'targetAttribute' => ['faktur_penjualan_id' => 'id']],
            [['jenis_pajak_id'], 'exist', 'skipOnError' => true, 'targetClass' => JenisPajak::class, 'targetAttribute' => ['jenis_pajak_id' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['transaksi_kas_id'], 'exist', 'skipOnError' => true, 'targetClass' => TransaksiKas::class, 'targetAttribute' => ['transaksi_kas_id' => 'id']],
            [['kas_id'], 'exist', 'skipOnError' => true, 'targetClass' => Kas::class, 'targetAttribute' => ['kas_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'date' => 'Date',
            'faktur_penjualan_id' => 'Faktur Penjualan',
            'kas_id' => 'Kas',
            'transaksi_kas_id' => 'Transaksi Kas',
            'no' => 'No',
            'retur_amount' => 'Retur Amount',
            'ganti_amount_cash' => 'Ganti Amount Cash',
            'ganti_amount_product' => 'Ganti Amount Product',
            'ganti_amount' => 'Ganti Amount',
            'jenis_pajak_id' => 'Jenis Pajak ',
            'tax_percent' => 'Tax Percent',
            'tax_total' => 'Tax Total',
            'amount' => 'Amount',
            'contact_id' => 'Contact',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'status' => 'Status',
        ];
    }

    public static function getStatusList()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_PUBLISH => 'Publish'
        ];
    }

    public function getStatuString()
    {
        return self::getStatusList()[$this->status];
    }

    public function getStatusHtml()
    {
        if ($this->status == self::STATUS_PUBLISH) {
            return '<span class="badge bg-success">Publish</span>';
        }
        if ($this->status == self::STATUS_DRAFT) {
            return '<span class="badge bg-secondary">Draft</span>';
        }
    }

    public function beforeSave($insert)
    {
        $this->calculateAmount();
        return parent::beforeSave($insert); // TODO: Change the autogenerated stub
    }

    public function calculateAmount()
    {
        $retur_amount = 0;
        $product_amount = 0;
        $tunai_amount = 0;
        foreach ($this->getCustomerReturItems()->all() as $item) {
            /* @var CustomerReturItem $item */
            $product_amount += $item->getProductAmount();
            $tunai_amount += $item->getTunaiAmount();
            $retur_amount += $item->getReturAmount();
        }

        $this->retur_amount = $retur_amount;
        $this->ganti_amount_cash = $tunai_amount;
        $this->ganti_amount_product = $product_amount;
        $this->ganti_amount = $this->ganti_amount_cash + $this->ganti_amount_product;

        if ($this->jenisPajak) {
            $this->tax_percent = $this->jenisPajak->tax;
            $this->tax_total = $this->ganti_amount * $this->tax_percent / 100;
        } else {
            $this->tax_percent = 0;
            $this->tax_total = 0;
        }

        $this->amount = $this->ganti_amount + $this->tax_total;
    }

    public function generateTransaksiKas()
    {
        $transKas = $this->transaksiKas;
        if (!$transKas) {
            $transKas = new TransaksiKas();
        }
        $transKas->kas_id = $this->kas_id;
        $transKas->date = $this->date;
        $transKas->total = $this->ganti_amount_cash;
        $transKas->type = TransaksiKas::TYPE_CREDIT;
        $transKas->contact_id = $this->contact_id;
        $transKas->note = "Ganti Tunai, Customer Retur : " . $this->no;
        if(!$transKas->save()){
            throw new ErrorException("Gagal menyimpan transaksi");
        }

        $this->transaksi_kas_id = $transKas->id;
        if(!$this->save()){
            throw new ErrorException("Gagal menyimpan transaksi di customer retur");
        }
    }

    public function publish()
    {
        $trans = Yii::$app->db->beginTransaction();
        try {
            $this->status = self::STATUS_PUBLISH;
            if (!$this->save()) {
                throw new ErrorException("Gagal publish customer retur");
            }

            foreach ($this->customerReturItems as $crItem) {
                $crItem->generateTransaction();
            }

            $this->generateTransaksiKas();

            $trans->commit();
        } catch (\Exception $e) {
            $trans->rollBack();
            throw $e;
        }
    }

    public function unpublish()
    {
        $trans = Yii::$app->db->beginTransaction();
        try {
            $this->status = self::STATUS_DRAFT;

            if (!$this->save()) {
                throw new ErrorException("Gagal unpublish customer retur");
            }

            foreach ($this->customerReturItems as $crItem) {
                $crItem->removeTransaction();
            }
            if ($this->transaksiKas) {
                $this->transaksiKas->delete();
            }
            $trans->commit();
        } catch (\Exception $e) {
            $trans->rollBack();
            throw $e;
        }

    }

    /**
     * Gets query for [[Contact]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getContact()
    {
        return $this->hasOne(Contact::class, ['id' => 'contact_id']);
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
     * Gets query for [[CustomerReturItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerReturItems()
    {
        return $this->hasMany(CustomerReturItem::class, ['customer_retur_id' => 'id']);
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
     * Gets query for [[JenisPajak]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJenisPajak()
    {
        return $this->hasOne(JenisPajak::class, ['id' => 'jenis_pajak_id']);
    }

    /**
     * Gets query for [[UpdatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }


    /**
     * Gets query for [[TransaksiKas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransaksiKas()
    {
        return $this->hasOne(TransaksiKas::class, ['id' => 'transaksi_kas_id']);
    }

    public function getKas()
    {
        return $this->hasOne(Kas::class, ['id' => 'kas_id']);
    }
}
