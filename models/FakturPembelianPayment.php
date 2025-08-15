<?php

namespace app\models;

use thamtech\uuid\helpers\UuidHelper;
use Yii;
use yii\base\ErrorException;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii\db\StaleObjectException;

/**
 * This is the model class for table "faktur_pembelian_payment".
 *
 * @property int $id
 * @property string|null $no
 * @property int $contact_id
 * @property int $faktur_pembelian_id
 * @property string|null $date
 * @property string|null $note
 * @property int|null $method
 * @property int|null $amount
 * @property int|null $transaksi_kas_id
 * @property int|null $kas_id
 * @property int $status
 * @property string|null $file
 * @property string|null $bank_nama
 * @property string|null $bank_no_rekening
 * @property string|null $bank_nama_pemilik
 * @property string|null $bank_referensi
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property FakturPembelian $fakturPembelian
 * @property Contact $contact
 * @property TransaksiKas $transaksiKas
 * @property Kas $kas
 * @property User $createdBy
 * @property User $updatedBy
 */
class FakturPembelianPayment extends \yii\db\ActiveRecord
{
    const METHOD_TUNAI = 0;
    const METHOD_TRANSFER = 1;
    const METHOD_GIRO_CEK = 2;

    const UPLOAD_PATH = '@app/uploads/faktur-pembelian-payment/';

    const STATUS_DRAFT = 0;
    const STATUS_PUBLISH = 1;

    public $file_upload;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'faktur_pembelian_payment';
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
                'value' => 'FPEM/PAYMENT/' . date('Y/m') . '/?', // format auto number. '?' will be replaced with generated number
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
            [['faktur_pembelian_id', 'contact_id', 'date', 'method', 'amount', 'kas_id'], 'required'],
            [['faktur_pembelian_id', 'method', 'created_by', 'updated_by', 'transaksi_kas_id', 'status', 'kas_id'], 'integer'],
            [['date'], 'safe'],
            [['status'], 'default', 'value'=>0],
            [['note', 'file'], 'string'],
            [['no'], 'string', 'max' => 30],
            [['no'], 'unique'],
            [['created_at', 'updated_at',
                'bank_nama', 'bank_no_rekening', 'bank_nama_pemilik', 'bank_referensi'
                ], 'safe'],
            [['amount'], 'number'],
            [['faktur_pembelian_id'], 'exist', 'skipOnError' => true, 'targetClass' => FakturPembelian::class, 'targetAttribute' => ['faktur_pembelian_id' => 'id']],
            [['transaksi_kas_id'], 'exist', 'skipOnError' => true, 'targetClass' => TransaksiKas::class, 'targetAttribute' => ['transaksi_kas_id' => 'id']],
            [['kas_id'], 'exist', 'skipOnError' => true, 'targetClass' => Kas::class, 'targetAttribute' => ['kas_id' => 'id']],
            ['file_upload', 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf', 'png', 'jpg', 'jpeg'], 'mimeTypes' => ['application/pdf', 'image/png', 'image/jpg', 'image/jpeg']]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'no' => 'No',
            'contact_id' => 'Contact',
            'transaksi_kas_id' => 'Transaksi Kas',
            'kas_id' => 'Buku Kas',
            'faktur_pembelian_id' => 'Faktur Pembelian',
            'date' => 'Date',
            'note' => 'Note',
            'status' => 'Status',
            'method' => 'Method',
            'file' => 'File Bukti Pembayaran',
            'bank_nama' => 'Nama Bank',
            'bank_no_rekening' => 'No Rekening',
            'bank_nama_pemilik' => 'Nama Pemilik',
            'bank_referensi' => 'No. Referensi',
        ];
    }

    public function attributeHints()
    {
        return [
            'file'=>'File berupa gambar / pdf dengan format jpg,png,pdf maks 2MB'
        ];
    }

    public function getStatusString()
    {
        return $this->status == self::STATUS_DRAFT  ? 'DRAFT' : 'PUBLISH';
    }
    public function getStatusHtml()
    {
        return $this->status == self::STATUS_DRAFT  ? '<span class="bg-secondary badge">Draft</span>' : '<span class="bg-success badge">Publish</span>';
    }


    public function getFullname()
    {
        return $this->no;
    }

    public static function getStatusList()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_PUBLISH => 'Publish',
        ];
    }
    public static function getMethodList()
    {
        return [
            self::METHOD_TUNAI => 'Tunai',
            self::METHOD_TRANSFER => 'Transfer',
            self::METHOD_GIRO_CEK => 'Giro / Cek',
        ];
    }

    public function uploadFile()
    {
        if ($this->file_upload) {
            $path = $this->getUploadPath();
            $filename = UuidHelper::uuid() . '.' . $this->file_upload->extension;
            $this->file_upload->saveAs($path . $filename);
            $this->file = $filename;
            $this->save(false);
        }
        return true;
    }

    public function getUploadPath()
    {
        return Yii::getAlias(self::UPLOAD_PATH);
    }

    public function getMethodString(){
        return self::getMethodList()[$this->method];
    }

    public function afterSave($insert, $changedAttributes)
    {
        if($this->status == self::STATUS_PUBLISH) {
            $this->fakturPembelian->updateAmountPaid();
            $this->generateTransaksiKas();
        }
        parent::afterSave($insert, $changedAttributes);
    }

    /**
     * @throws \Throwable
     * @throws StaleObjectException
     */
    public function afterDelete()
    {
        $this->fakturPembelian->updateAmountPaid();
        if($this->transaksiKas){ $this->transaksiKas->delete(); }
        parent::afterDelete();
    }

    public function updateTransaksiKas(){
        if($this->transaksiKas){
            $this->transaksiKas->kas_id = $this->kas_id;
            $this->transaksiKas->date = $this->date;
            $this->transaksiKas->total = $this->amount;
            $this->transaksiKas->contact_id = $this->contact_id;
            $this->transaksiKas->bank_nama = $this->bank_nama;
            $this->transaksiKas->bank_no_rekening = $this->bank_no_rekening;
            $this->transaksiKas->bank_nama_pemilik = $this->bank_nama_pemilik;
            $this->transaksiKas->bank_referensi = $this->bank_referensi;
            $this->transaksiKas->save();
        }
    }

//    public function getKas(){
//        switch ($this->method){
//            case self::METHOD_TUNAI:
//                return Option::get(Option::METHOD_CASH_KAS_ID);
//            case self::METHOD_TRANSFER:
//                return Option::get(Option::METHOD_TRANSFER_KAS_ID);
//            case self::METHOD_GIRO_CEK:
//                return Option::get(Option::METHOD_GIRO_KAS_ID);
//        }
//        return null;
//    }

    public function  generateTransaksiKas(){
        if(!$this->transaksiKas){
            $kas_id = $this->kas_id;
            $transaksiKas = new TransaksiKas();
            $transaksiKas->kas_id = $kas_id;
            $transaksiKas->contact_id = $this->contact_id;
            $transaksiKas->date = $this->date;
            $transaksiKas->total = $this->amount;
            $transaksiKas->type = TransaksiKas::TYPE_CREDIT;
            $transaksiKas->is_withdraw = 0;
            $transaksiKas->is_deposit = 0;
            $transaksiKas->kategori_transaksi_id = Option::get(Option::KATEGORI_TRANSAKSI_FAKTUR_PEMBELIAN_PAYMENT);
            $transaksiKas->note = "Pembayaran Faktur Pembelian No. #".$this->fakturPembelian->no.' Ref: '.$this->no;
            $transaksiKas->bank_nama = $this->bank_nama;
            $transaksiKas->bank_no_rekening = $this->bank_no_rekening;
            $transaksiKas->bank_nama_pemilik = $this->bank_nama_pemilik;
            $transaksiKas->bank_referensi = $this->bank_referensi;
            if(!$transaksiKas->save()){
                throw new ErrorException("Transaksi kas gagal di simpan");
            }

            $this->transaksi_kas_id = $transaksiKas->id;
            $this->save();
        }else{
            $this->updateTransaksiKas();
        }
    }

    /**
     * Gets query for [[FakturPembelian]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFakturPembelian()
    {
        return $this->hasOne(FakturPembelian::class, ['id' => 'faktur_pembelian_id']);
    }

    public function getContact()
    {
        return $this->hasOne(Contact::class, ['id' => 'contact_id']);
    }
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }
    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }
    public function getTransaksiKas()
    {
        return $this->hasOne(TransaksiKas::class, ['id' => 'transaksi_kas_id']);
    }
    public function getKas()
    {
        return $this->hasOne(Kas::class, ['id'=>'kas_id']);
    }
}
