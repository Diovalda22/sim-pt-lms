<?php

namespace app\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "surat_jalan".
 *
 * @property int $id
 * @property string|null $no
 * @property string $date
 * @property int $contact_id
 * @property int|null $faktur_penjualan_id
 * @property string|null $nama_pengirim
 * @property string|null $no_hp_pengirim
 * @property string|null $nama_penerima
 * @property string|null $no_hp_penerima
 * @property string|null $note
 * @property int|null $status
 * @property string $type
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $is_tampil_sn
 * @property int|null $is_berpajak
 *
 * @property Contact $contact
 * @property FakturPenjualan $fakturPenjualan
 * @property SuratJalanProduct[] $suratJalanProducts
 * @property User $createdBy
 * @property User $updatedBy
 */
class SuratJalan extends \yii\db\ActiveRecord
{
    const STATUS_BELUM_DIKIRIM = 0;
    const STATUS_DIKIRIM = 1;
    const STATUS_DITERIMA = 2;
    const STATUS_CLOSE = 3;


    const TYPE_TANPA_TYPE = '';
    const TYPE_JUAL = 'Jual';
    const TYPE_KSO = 'KSO';
    const TYPE_FOC = 'FOC';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'surat_jalan';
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
            // [
            //     'class' => 'mdm\autonumber\Behavior',
            //     'attribute' => 'no', // required
            //     'value' => 'SJ/' . date('Y/m') . '/?', // format auto number. '?' will be replaced with generated number
            //     'digit' => 4 // optional, default to null.
            // ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date', 'contact_id',  'date'], 'required'],
            [['date', 'created_at', 'updated_at'], 'safe'],
            [['contact_id', 'faktur_penjualan_id', 'status', 'created_by', 'updated_by', 'is_tampil_sn', 'is_berpajak'], 'integer'],
            [['note'], 'string'],
            [['no'], 'string', 'max' => 50],
            [['nama_pengirim', 'no_hp_pengirim', 'nama_penerima', 'no_hp_penerima'], 'string', 'max' => 100],
            [['no'], 'unique'],
            [['type'], 'string'],
            [['type'], 'in', 'range' => array_keys(self::getTypeList())],
            [['status'], 'in', 'range' => array_keys(self::getStatusList())],
            ['type', 'default', 'value'=>self::TYPE_TANPA_TYPE],
            [['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contact::class, 'targetAttribute' => ['contact_id' => 'id']],
            [['faktur_penjualan_id'], 'exist', 'skipOnError' => true, 'targetClass' => FakturPenjualan::class, 'targetAttribute' => ['faktur_penjualan_id' => 'id']],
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
            'date' => 'Date',
            'contact_id' => 'Contact',
            'faktur_penjualan_id' => 'Faktur Penjualan',
            'nama_pengirim' => 'Nama Pengirim',
            'no_hp_pengirim' => 'No Hp Pengirim',
            'nama_penerima' => 'Nama Penerima',
            'no_hp_penerima' => 'No Hp Penerima',
            'note' => 'Note',
            'status' => 'Status',
            'is_tampil_sn' => 'Tampil SN saat Download?',
            'is_berpajak' => 'Apakah Surat Jalan Berpajak?',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }
    public function getFullname()
    {
        return $this->no;
    }

    public static function getTypeList()
    {
        return [
            self::TYPE_TANPA_TYPE => 'Tidak memiliki type',
            self::TYPE_JUAL => 'Jual',
            self::TYPE_KSO => 'KSO',
            self::TYPE_FOC => 'FOC',
        ];
    }
    public function  getTypeString()
    {
        return self::getTypeList()[$this->type];
    }
    public static function getStatusList()
    {
        return [
            self::STATUS_BELUM_DIKIRIM => 'Belum Dikirim',
            self::STATUS_DIKIRIM => 'Proses Kirim',
            self::STATUS_DITERIMA => 'Diterima',
            self::STATUS_CLOSE => 'Close',
        ];
    }
    public function  getStatusString()
    {
        return self::getStatusList()[$this->status];
    }

    public function  getStatusHtml()
    {
        if ($this->status == self::STATUS_BELUM_DIKIRIM) {
            return '<span class="badge bg-secondary">Belum Dikirim</span>';
        }
        if ($this->status == self::STATUS_DIKIRIM) {
            return '<span class="badge bg-primary">Proses Kirim</span>';
        }
        if ($this->status == self::STATUS_DITERIMA) {
            return '<span class="badge bg-success">Sudah Diterima</span>';
        }
        if ($this->status == self::STATUS_CLOSE) {
            return '<span class="badge bg-light text-dark">Closed</span>';
        }
    }

    public function  isBelumDikirim()
    {
        return $this->status == self::STATUS_BELUM_DIKIRIM;
    }
    public function  isDikirim()
    {
        return $this->status == self::STATUS_DIKIRIM;
    }
    public function  isDiterima()
    {
        return $this->status == self::STATUS_DITERIMA;
    }
    public function  isClose()
    {
        return $this->status == self::STATUS_CLOSE;
    }


    public function beforeSave($insert)
    {
        if (empty($this->no)) {
            $current_year = Option::get('current_year', true);
            if(!$current_year){
                $current_year = date('Y');
                Option::set('current_year', $current_year);
            }

            if($current_year !==    date('Y')){
                // reset nomor surat jalan
                Option::set('surat_jalan_last_no', 0, true);
                Option::set('current_year', date('Y'));
            }

            $last_no = (int) Option::get('surat_jalan_last_no', true);
            if (!$last_no) {
                $last_no = 0;
            }
            $last_no++;

            $romawi = [
                1 => 'I',
                2 => 'II',
                3 => 'III',
                4 => 'IV',
                5 => 'V',
                6 => 'VI',
                7 => 'VII',
                8 => 'VIII',
                9 => 'IX',
                10 => 'X',
                11 => 'XI',
                12 => 'XII',
            ];

            $bln = date('n');
            $thn = date('Y');

            while (true){
                $no = str_pad($last_no, 4, '0', STR_PAD_LEFT) . '/LABO/SJ/' . $romawi[$bln] . '/' . $thn;

                // check database
                $exist = SuratJalan::find()->where(['no' => $no])->exists();
                if(!$exist) {
                    break;
                }
                $last_no++;
            }

            $this->no = $no;

            Option::set('surat_jalan_last_no', $last_no, true);
        }

        return parent::beforeSave($insert);
    }

    public function afterSave($insert, $changedAttributes)
    {
        if (!$this->isClose()) {
            foreach ($this->suratJalanProducts as $pbProduct) {
                if ($pbProduct->warehouseTransaction) {
                    $pbProduct->warehouseTransaction->delete();
                }
            }
        }

        if ($this->isClose()) {
            foreach ($this->suratJalanProducts as $pbProduct) {
                $pbProduct->generateWarehouseTransaction();
            }
        }

        parent::afterSave($insert, $changedAttributes);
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

    /**
     * Gets query for [[SuratJalanProducts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSuratJalanProducts()
    {
        return $this->hasMany(SuratJalanProduct::class, ['surat_jalan_id' => 'id']);
    }
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }
    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }
}
