<?php

namespace app\models;

use app\components\NumberHelper;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "faktur_penjualan".
 *
 * @property int $id
 * @property int $contact_id
 * @property int|null $sales_id
 * @property string|null $no
 * @property string|null $no_faktur_pajak
 * @property string|null $date
 * @property string|null $due_date
 * @property string|null $note
 * @property float|null $total_item
 * @property float|null $biaya_lainnya atau di sebut ongkir
 * @property float|null $sub_amount
 * @property float|null $tax_percent
 * @property float|null $tax_total
 * @property float|null $discount
 * @property float|null $amount
 * @property float|null $amount_paid
 * @property int|null $status_payment
 * @property int|null $jenis_pajak_id
 * @property string|null $ref
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $is_tampil_sn
 *
 * @property Contact $contact
 * @property Contact $sales
 * @property JenisPajak $jenisPajak
 * @property FakturPenjualanItem[] $fakturPenjualanItems
 * @property FakturPenjualanPayment[] $fakturPenjualanPayments
 * @property SuratJalan[] $suratJalans
 * @property User $createdBy
 * @property User $updatedBy
 */
class FakturPenjualan extends \yii\db\ActiveRecord
{
    const STATUS_PAYMENT_UNPAID = 0;
    const STATUS_PAYMENT_PARTIAL = 1;
    const STATUS_PAYMENT_PAID = 2;

    const SCENARIO_UPDATE = 'update';

    /**
     * @var float $current_amount_paid only for temporary use in report
     */
    public ?float $current_amount_paid;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'faktur_penjualan';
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
            //     'value' => 'INV/'.date('Y/m').'/?' , // format auto number. '?' will be replaced with generated number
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
            [['contact_id', 'date', 'due_date', 'amount', 'sub_amount',], 'required'],
            [['contact_id', 'status_payment', 'created_by', 'updated_by', 'jenis_pajak_id', 'sales_id', 'is_tampil_sn'], 'integer'],
            [['date', 'due_date', 'created_at', 'updated_at', 'no_faktur_pajak'], 'safe'],
            [['note', 'ref'], 'string'],
            [['sub_amount', 'tax_percent', 'tax_total', 'discount', 'amount', 'amount_paid', 'total_item', 'biaya_lainnya'], 'number'],
            [['sub_amount', 'tax_percent', 'tax_total', 'discount', 'amount', 'amount_paid', 'status_payment', 'total_item', 'biaya_lainnya'], 'default', 'value' => 0],
            [['no'], 'string', 'max' => 100],
            [['no'], 'unique', 'on' => self::SCENARIO_UPDATE],
            [['status_payment'], 'default', 'value' => self::STATUS_PAYMENT_UNPAID],
            [['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contact::class, 'targetAttribute' => ['contact_id' => 'id']],
            [['sales_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contact::class, 'targetAttribute' => ['sales_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'contact_id' => 'Customer',
            'sales_id' => 'Sales',
            'no' => 'No. Faktur Penjualan',
            'no_faktur_pajak' => 'No. Faktur Pajak',
            'date' => 'Date',
            'due_date' => 'Due Date',
            'note' => 'Note',
            'total_item' => 'Total Item',
            'biaya_lainnya' => 'Biaya Lainnya',
            'sub_amount' => 'Sub Amount',
            'jenis_pajak_id' => 'Jenis Pajak',
            'tax_percent' => 'Tax Percent',
            'tax_total' => 'Tax Total',
            'discount' => 'Discount',
            'amount' => 'Amount',
            'amount_paid' => 'Amount Paid',
            'status_payment' => 'Status Payment',
            'ref' => 'Ref',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'is_tampil_sn' => 'Tampil SN Saat Download?',
        ];
    }
    public function getFullname()
    {
        return $this->no . ' - ' . Yii::$app->formatter->asCurrency($this->amount) . ' + Ongkir :' . Yii::$app->formatter->asCurrency($this->biaya_lainnya);
    }

    public function isBerpajak()
    {
        return $this->jenis_pajak_id !== null && $this->tax_total  !== 0 && $this->tax_percent  !== 0;
    }


    public function updateAmountPaid()
    {
        $this->amount_paid = (float) FakturPenjualanPayment::find()->where(['faktur_penjualan_id' => $this->id])->sum('amount');
        $total = $this->amount + $this->biaya_lainnya;
        if ($this->amount_paid >= $total) {
            $this->status_payment = self::STATUS_PAYMENT_PAID;
        }
        if ($this->amount_paid > 0 && $this->amount_paid < $total) {
            $this->status_payment = self::STATUS_PAYMENT_PARTIAL;
        }
        if ($this->amount_paid == 0) {
            $this->status_payment = self::STATUS_PAYMENT_UNPAID;
        }
        $this->save();
    }

    public static function getStatusPaymentList()
    {
        return [
            self::STATUS_PAYMENT_UNPAID => 'Unpaid',
            self::STATUS_PAYMENT_PARTIAL => 'Partial',
            self::STATUS_PAYMENT_PAID => 'Paid',
        ];
    }
    public function getStatusPaymentString()
    {
        return self::getStatusPaymentList()[$this->status_payment];
    }
    public function getStatusPaymentHtml()
    {
        if ($this->status_payment == self::STATUS_PAYMENT_UNPAID) {
            return '<span class="badge bg-danger">Unpaid</span>';
        }
        if ($this->status_payment == self::STATUS_PAYMENT_PARTIAL) {
            return '<span class="badge bg-warning">Partial</span>';
        }
        if ($this->status_payment == self::STATUS_PAYMENT_PAID) {
            return '<span class="badge bg-success">Paid</span>';
        }

        return '';
    }


    public function addEmptyItem()
    {
        $item = new FakturPenjualanItem();
        $item->faktur_penjualan_id = $this->id;
        $item->qty = 1;
        $item->save(false);
    }

    public function beforeSave($insert)
    {
        if (!$this->jenisPajak && empty($this->no) && !$insert) {
            $last_no = (int) Option::get('surat_jalan_last_no');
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
            $thn = date('y');

            $this->no = str_pad($last_no, 4, '0', STR_PAD_LEFT) . '/' . $romawi[$bln] . '/' . $thn;

            Option::set('surat_jalan_last_no', (string) $last_no);
        }


        $this->calculateTotal();
        return parent::beforeSave($insert);
    }
    public function calculateTotal()
    {

        $year = date('Y', strtotime($this->date));

        if (empty($this->discount))
            $this->discount = 0;

        $this->total_item = (float) $this->getFakturPenjualanItems()->sum('amount');;
        $this->sub_amount = $this->total_item - ((float) $this->discount);

        $this->tax_total = 0;

        if ($this->jenis_pajak_id) {
            $this->tax_percent = $this->jenisPajak->tax;

            if ($year >= 2025) {
                $this->tax_total = NumberHelper::bulatkan($this->sub_amount * $this->tax_percent / 100);;
            }else {
                $total_pajak = $this->sub_amount * $this->tax_percent / 100;
                $l = $total_pajak - floor($total_pajak);

                $w = floor($total_pajak);
                if ($l >= 0.5) {
                    $w++;
                }

                $this->tax_total = $w;
            }

        } else {
            $this->jenis_pajak_id = null;
            $this->tax_percent = 0;
            $this->tax_total = 0;
        }


        //        $this->sub_amount = $total_sebelum_pajak + $this->tax_total;
        $this->amount =  $this->sub_amount + $this->tax_total;


        // check if year >= 2025
        if ($year >= 2025) {
            // bulatkan pajak
            $this->tax_total = NumberHelper::bulatkan($this->tax_total);
            $this->amount = NumberHelper::bulatkan($this->amount);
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
    public function getSales()
    {
        return $this->hasOne(Contact::class, ['id' => 'sales_id']);
    }

    public function getJenisPajak()
    {
        return $this->hasOne(JenisPajak::class, ['id' => 'jenis_pajak_id']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    /**
     * Gets query for [[FakturPenjualanItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFakturPenjualanItems()
    {
        return $this->hasMany(FakturPenjualanItem::class, ['faktur_penjualan_id' => 'id']);
    }

    /**
     * Gets query for [[FakturPenjualanPayments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFakturPenjualanPayments()
    {
        return $this->hasMany(FakturPenjualanPayment::class, ['faktur_penjualan_id' => 'id']);
    }
    public function getSuratJalans()
    {
        return $this->hasMany(SuratJalan::class, ['faktur_penjualan_id' => 'id']);
    }
}
