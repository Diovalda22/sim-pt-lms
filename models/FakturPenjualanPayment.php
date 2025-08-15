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
 * This is the model class for table "faktur_penjualan_payment".
 *
 * @property int $id
 * @property string|null $no
 * @property int $faktur_penjualan_id
 * @property int $contact_id
 * @property string|null $date
 * @property string|null $note
 * @property int|null $method
 * @property float|null $amount
 * @property string|null $file
 * @property int|null $transaksi_kas_id
 * @property int|null $kas_id
 * @property int $status
 * @property string|null $bank_nama
 * @property string|null $bank_no_rekening
 * @property string|null $bank_nama_pemilik
 * @property string|null $bank_referensi
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property Contact $contact
 * @property FakturPenjualan $fakturPenjualan
 * @property TransaksiKas $transaksiKas
 * @property Kas $kas
 * @property User $createdBy
 * @property User $updatedBy
 */
class FakturPenjualanPayment extends \yii\db\ActiveRecord
{
    const METHOD_TUNAI = 0;
    const METHOD_TRANSFER = 1;
    const METHOD_GIRO_CEK = 2;

    const UPLOAD_PATH = '@app/uploads/faktur-penjualan-payment/';

    const STATUS_DRAFT = 0;
    const STATUS_PUBLISH = 1;

    public $file_upload;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'faktur_penjualan_payment';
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
                'value' => 'INV/PAYMENT/' . date('Y/m') . '/?', // format auto number. '?' will be replaced with generated number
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
            [['faktur_penjualan_id', 'contact_id', 'date', 'method', 'amount', 'kas_id'], 'required'],
            [['faktur_penjualan_id', 'contact_id', 'method', 'created_by', 'updated_by', 'status', 'kas_id'], 'integer'],
            [['date',
                'bank_nama', 'bank_no_rekening', 'bank_nama_pemilik', 'bank_referensi',
                'created_at', 'updated_at'], 'safe'],
            [['note', 'file'], 'string'],
            [['amount'], 'number'],
            [['status'], 'default', 'value' => 0],
            [['no'], 'string', 'max' => 30],
            [['no'], 'unique'],
            [['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contact::class, 'targetAttribute' => ['contact_id' => 'id']],
            [['faktur_penjualan_id'], 'exist', 'skipOnError' => true, 'targetClass' => FakturPenjualan::class, 'targetAttribute' => ['faktur_penjualan_id' => 'id']],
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
            'faktur_penjualan_id' => 'Faktur Penjualan',
            'contact_id' => 'Contact',
            'transaksi_kas_id' => 'Transaksi Kas',
            'kas_id' => 'Buku Kas',
            'date' => 'Date',
            'note' => 'Note',
            'method' => 'Method',
            'amount' => 'Amount',
            'file' => 'File',
            'status' => 'Status',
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

    public function attributeHints()
    {
        return [
            'file' => 'File berupa gambar / pdf dengan format jpg,png,pdf maks 2MB'
        ];
    }

    public function getStatusString()
    {
        return $this->status == self::STATUS_DRAFT ? 'DRAFT' : 'PUBLISH';
    }

    public function getStatusHtml()
    {
        return $this->status == self::STATUS_DRAFT ? '<span class="bg-secondary badge">Draft</span>' : '<span class="bg-success badge">Publish</span>';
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

    public function getMethodString()
    {
        return self::getMethodList()[$this->method];
    }

    public function afterSave($insert, $changedAttributes)
    {
        if ($this->status == self::STATUS_PUBLISH) {
            $this->generateTransaksiKas();
            $this->fakturPenjualan->updateAmountPaid();
        }
        parent::afterSave($insert, $changedAttributes);
    }

    /**
     * @throws StaleObjectException
     * @throws \Throwable
     */
    public function afterDelete()
    {
        $this->fakturPenjualan->updateAmountPaid();
        if ($this->transaksiKas) {
            $this->transaksiKas->delete();
        }
        parent::afterDelete();
    }

    public function updateTransaksiKas()
    {
        if ($this->transaksiKas) {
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


    public function generateTransaksiKas()
    {
        if (!$this->transaksiKas) {
            $kas_id = $this->kas_id;
            $transaksiKas = new TransaksiKas();
            $transaksiKas->kas_id = $kas_id;
            $transaksiKas->contact_id = $this->contact_id;
            $transaksiKas->date = $this->date;
            $transaksiKas->total = $this->amount;
            $transaksiKas->type = TransaksiKas::TYPE_DEBIT;
            $transaksiKas->is_withdraw = 0;
            $transaksiKas->is_deposit = 0;
            $transaksiKas->kategori_transaksi_id = Option::get(Option::KATEGORI_TRANSAKSI_FAKTUR_PENJUALAN_PAYMENT);
            $transaksiKas->note = "Pembayaran Faktur Penjualan No. #" . $this->fakturPenjualan->no . ' Ref: ' . $this->no;
            $transaksiKas->bank_nama = $this->bank_nama;
            $transaksiKas->bank_no_rekening = $this->bank_no_rekening;
            $transaksiKas->bank_nama_pemilik = $this->bank_nama_pemilik;
            $transaksiKas->bank_referensi = $this->bank_referensi;
            if (!$transaksiKas->save()) {
                throw new ErrorException("Transaksi kas gagal di simpan");
            }

            $this->transaksi_kas_id = $transaksiKas->id;
            $this->save();
        } else {
            $this->updateTransaksiKas();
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
     * Gets query for [[FakturPenjualan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFakturPenjualan()
    {
        return $this->hasOne(FakturPenjualan::class, ['id' => 'faktur_penjualan_id']);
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
        return $this->hasOne(Kas::class, ['id' => 'kas_id']);
    }
}
