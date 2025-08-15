<?php

namespace app\models;

use Yii;
use yii\base\ErrorException;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "supplier_retur".
 *
 * @property int $id
 * @property int $contact_id
 * @property int $status
 * @property string|null $no
 * @property string $date
 * @property string|null $note
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property Contact $contact
 * @property User $createdBy
 * @property SupplierReturItem[] $supplierReturItems
 * @property User $updatedBy
 */
class SupplierRetur extends \yii\db\ActiveRecord
{
    const STATUS_DRAFT = 0;
    const STATUS_PUBLISH= 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'supplier_retur';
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
                'value' => 'SR/' . date('Y/m') . '/?', // format auto number. '?' will be replaced with generated number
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
            [['contact_id', 'date'], 'required'],
            [['contact_id', 'created_by', 'updated_by', 'status'], 'integer'],
            [['date', 'created_at', 'updated_at'], 'safe'],
            [['note'], 'string'],
            [['no'], 'string', 'max' => 50],
            [['no'], 'unique'],
            [['status'], 'default', 'value'=>self::STATUS_DRAFT],
            [['contact_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contact::class, 'targetAttribute' => ['contact_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['updated_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'contact_id' => 'Contact',
            'no' => 'No',
            'date' => 'Date',
            'note' => 'Note',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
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

    public function publish(){
        $this->status = self::STATUS_PUBLISH;

        if(!$this->save()){
            throw new ErrorException("Gagal mempublish supplier retur");
        }

        foreach($this->supplierReturItems as $item){
            $item->generateWarehouseTransaction();
        }
    }

    public function unpublish(){
        $this->status = self::STATUS_DRAFT;
        if(!$this->save()){
            throw new ErrorException("Gagal unplublish supplier retur");
        }

        foreach($this->supplierReturItems as $item){
            $item->removeWarehouseTransaction();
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
     * Gets query for [[SupplierReturItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSupplierReturItems()
    {
        return $this->hasMany(SupplierReturItem::class, ['supplier_retur_id' => 'id']);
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
}
