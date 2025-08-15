<?php

namespace app\models;

use app\components\NumberHelper;
use thamtech\uuid\helpers\UuidHelper;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "faktur_pembelian".
 *
 * @property int $id
 * @property int $status_payment
 * @property int $contact_id
 * @property int|null $purchase_order_id
 * @property string|null $no
 * @property string|null $no_faktur_pajak
 * @property string|null $date
 * @property string|null $due_date
 * @property string|null $note
 * @property float|null $sub_amount
 * @property float|null $tax_percent
 * @property float|null $tax_total
 * @property float|null $discount
 * @property float|null $amount
 * @property float|null $amount_paid
 * @property float|null $ongkir
 * @property string|null $ref
 * @property string|null $file
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property Contact $contact
 * @property FakturPembelianPayment[] $fakturPembelianPayments
 * @property FakturPembelianItem[] $fakturPembelianItems
 * @property PurchaseOrder $purchaseOrder
 * @property User $createdBy
 * @property User $updatedBy
 */
class FakturPembelian extends \yii\db\ActiveRecord
{
    const STATUS_PAYMENT_UNPAID = 0;
    const STATUS_PAYMENT_PARTIAL = 1;
    const STATUS_PAYMENT_PAID = 2;

    /**
     * @var float $current_amount_paid for report on
     */
    public $current_amount_paid;


    public $file_upload;
    const UPLOAD_PATH = '@app/uploads/faktur-pembelian/';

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
    public static function tableName()
    {
        return 'faktur_pembelian';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['contact_id', 'no', 'amount', 'sub_amount', 'tax_percent', 'tax_total', 'discount'], 'required'],
            [['contact_id', 'purchase_order_id', 'created_by', 'updated_by', 'status_payment'], 'integer'],
            [['date', 'due_date', 'created_at', 'updated_at', 'no_faktur_pajak'], 'safe'],
            [['note', 'ref', 'file'], 'string'],
            [['status_payment'], 'default', 'value' => 0],
            [['sub_amount', 'tax_percent', 'tax_total', 'discount', 'amount', 'amount_paid'], 'number'],
            [['sub_amount', 'tax_percent', 'tax_total', 'discount', 'amount', 'amount_paid', 'ongkir'], 'default', 'value' => 0],
            [['no'], 'string', 'max' => 100],
            [['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contact::class, 'targetAttribute' => ['contact_id' => 'id']],
            [['purchase_order_id'], 'exist', 'skipOnError' => true, 'targetClass' => PurchaseOrder::class, 'targetAttribute' => ['purchase_order_id' => 'id']],
            ['file_upload', 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf'], 'mimeTypes' => ['application/pdf']]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'status_payment' => 'Status Payment',
            'contact_id' => 'Contact',
            'purchase_order_id' => 'Purchase Order',
            'no' => 'No. Faktur',
            'no_faktur_pajak' => 'No. Faktur Pajak',
            'date' => 'Date',
            'due_date' => 'Due Date',
            'note' => 'Deskripsi Faktur',
            'sub_amount' => 'Sub Amount',
            'tax_percent' => 'Tax Percent',
            'tax_total' => 'Tax Total',
            'discount' => 'Discount',
            'amount' => 'Amount',
            'amount_paid' => 'Amount Paid',
            'ongkir' => 'Ongkir',
            'ref' => 'Ref',
            'file' => 'File Faktur (PDF)',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    public function getFullname()
    {
        return $this->no . ' - ' . Yii::$app->formatter->asCurrency($this->amount);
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

    public function updateAmountPaid()
    {
        $this->amount_paid = (float)FakturPembelianPayment::find()->where(['faktur_pembelian_id' => $this->id])->sum('amount');
        if ($this->amount_paid >= $this->amount) {
            $this->status_payment = self::STATUS_PAYMENT_PAID;
        }
        if ($this->amount_paid > 0 && $this->amount_paid < $this->amount) {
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
     * Gets query for [[FakturPembelianPayments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFakturPembelianPayments()
    {
        return $this->hasMany(FakturPembelianPayment::class, ['faktur_pembelian_id' => 'id']);
    }

    public function getFakturPembelianItems()
    {
        return $this->hasMany(FakturPembelianItem::class, ['faktur_pembelian_id' => 'id']);
    }

    /**
     * Gets query for [[PurchaseOrder]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::class, ['id' => 'purchase_order_id']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    public function addEmptyItem()
    {
        $item = new FakturPembelianItem();
        $item->faktur_pembelian_id = $this->id;
        $item->qty = 1;
        $item->save(false);
    }


    public function calculateTotal()
    {

        if (empty($this->discount))
            $this->discount = 0;

        $this->sub_amount = $this->getFakturPembelianItems()->sum('total');
        $total_sebelum_pajak = $this->sub_amount - ((float)$this->discount);

        $this->tax_percent = (float)$this->tax_percent;

        $this->ongkir = (float) $this->ongkir;

        $this->tax_total = NumberHelper::bulatkan($total_sebelum_pajak * $this->tax_percent / 100);
        $this->amount = NumberHelper::bulatkan($total_sebelum_pajak + $this->tax_total + $this->ongkir);
    }
}
