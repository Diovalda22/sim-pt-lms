<?php

namespace app\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "transaksi_kas".
 *
 * @property int $id
 * @property string $no
 * @property int $kas_id
 * @property string $date
 * @property float $total
 * @property int $type
 * @property int|null $is_withdraw
 * @property int|null $is_deposit
 * @property int|null $kategori_transaksi_id
 * @property int|null $contact_id
 * @property string|null $note
 * @property string|null $bank_nama
 * @property string|null $bank_no_rekening
 * @property string|null $bank_nama_pemilik
 * @property string|null $bank_referensi
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property Kas $kas
 * @property Contact $contact
 * @property User $createdBy
 * @property User $updatedBy
 * @property KategoriTransaksi $kategoriTransaksi
 * @property FakturPenjualanPayment|null $fakturPenjualanPayment
 * @property FakturPembelianPayment|null $fakturPembelianPayment
 */
class TransaksiKas extends \yii\db\ActiveRecord
{
    const TYPE_DEBIT = 0;
    const TYPE_CREDIT = 1;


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
                'value' => 'TRANSAKSI/'.date('Y/m').'/?' , // format auto number. '?' will be replaced with generated number
                'digit' => 6 // optional, default to null.
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaksi_kas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['kas_id', 'date', 'total', 'type'], 'required'],
            [['kas_id', 'type', 'is_withdraw', 'is_deposit', 'kategori_transaksi_id'], 'integer'],
            [[
                'date', 'bank_nama', 'bank_no_rekening', 'bank_nama_pemilik', 'bank_referensi',
                'created_at', 'updated_at', 'created_by', 'updated_by'], 'safe'],
            [['is_withdraw', 'is_deposit'], 'default', 'value' => 0],
            [['total'], 'number'],
            [['note'], 'string'],
            [['no'], 'string'],
            [['no'], 'unique'],
            ['kategori_transaksi_id', 'validateKategoriTransaksi'],
            [['kas_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Kas::className(),
                'targetAttribute' => ['kas_id' => 'id']],
            [['kategori_transaksi_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => KategoriTransaksi::className(),
                'targetAttribute' => ['kategori_transaksi_id' => 'id']],
            [['contact_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Contact::className(),
                'targetAttribute' => ['contact_id' => 'id']],
        ];
    }

    public function validateKategoriTransaksi()
    {
        if($this->kategori_transaksi_id){
            $kategori = KategoriTransaksi::findOne($this->kategori_transaksi_id);
            if($kategori->children){
                $this->addError('kategori_transaksi_id', 'Kategori Transaksi tidak boleh memiliki sub kategori');
            }
            if($kategori->type != $this->type){
                $this->addError('kategori_transaksi_id', 'Kategori Transaksi tidak sesuai dengan Type');
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'no' => 'No.',
            'kas_id' => 'Buku Kas',
            'date' => 'Date',
            'total' => 'Total',
            'type' => 'Type',
            'is_withdraw' => 'Is Withdraw',
            'contact_id' => 'Contact',
            'kategori_transaksi_id' => 'Kategori Transaksi',
            'note' => 'Note',
            'bank_nama' => 'Nama Bank',
            'bank_no_rekening' => 'No Rekening',
            'bank_nama_pemilik' => 'Nama Pemilik',
            'bank_referensi' => 'No. Referensi',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    public function  getFullname(){
        return $this->no;
    }


    public function getTypeString()
    {
        return self::getTypeList()[$this->type];
    }

    public static function getTypeList()
    {
        return [
            self::TYPE_DEBIT => 'Debit (Pendapatan)',
            self::TYPE_CREDIT => 'Credit (Pengeluaran)',
        ];
    }

    public function getTypeHtml()
    {
        if ($this->type == self::TYPE_CREDIT) {
            return '<span class="badge bg-danger">Credit (Pengeluaran)</span>';
        }

        return '<span class="badge bg-success">Debit (Pendapatan)</span>';
    }

    /**
     * Gets query for [[Kas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKas()
    {
        return $this->hasOne(Kas::className(), ['id' => 'kas_id']);
    }

    /**
     * Gets query for [[KategoriTransaksi]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKategoriTransaksi()
    {
        return $this->hasOne(KategoriTransaksi::className(), ['id' => 'kategori_transaksi_id']);
    }
    public function getContact()
    {
        return $this->hasOne(Contact::className(), ['id' => 'contact_id']);
    }
    public function getCreatedBy(){
        return $this->hasOne(User::class, ['id'=>'created_by']);
    }
    public function getUpdatedBy(){
        return $this->hasOne(User::class, ['id'=>'updated_by']);
    }

    public function getFakturPenjualanPayment()
    {
        return $this->hasOne(FakturPenjualanPayment::class, ['transaksi_kas_id' => 'id']);
    }
    public function getFakturPembelianPayment()
    {
        return $this->hasOne(FakturPembelianPayment::class, ['transaksi_kas_id' => 'id']);
    }
}
