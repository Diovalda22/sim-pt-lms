<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "contact".
 *
 * @property int $id
 * @property int|null $type
 * @property string|null $name
 * @property string|null $company
 * @property string|null $address
 * @property string|null $city
 * @property string|null $province
 * @property string|null $postal_code
 * @property string|null $phone
 * @property string|null $telp
 * @property string|null $whatsapp
 * @property string|null $email
 * @property string|null $npwp
 * @property string|null $npwp_nama
 * @property string|null $note
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property PurchaseOrder[] $purchase-order
 */
class Contact extends \yii\db\ActiveRecord
{
    const TYPE_CUSTOMER = 1;
    const TYPE_VENDOR = 2;
    const TYPE_STAFF = 3;
    const TYPE_SALES = 4;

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
        return 'contact';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type'], 'integer'],
            [['address'], 'string'],
            [['created_at', 'updated_at', 'npwp', 'note'], 'safe'],
            [['name', 'company', 'city', 'province', 'email', 'npwp_nama'], 'string', 'max' => 200],
            [['postal_code'], 'string', 'max' => 10],
            [['phone', 'telp', 'whatsapp'], 'string', 'max' => 20],
            ['name', 'unique','targetAttribute' => ['name', 'type'], 'message'=>'Nama sudah ada di database']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'type' => 'Type',
            'name' => 'Name',
            'company' => 'Company',
            'address' => 'Address',
            'city' => 'City',
            'province' => 'Province',
            'postal_code' => 'Postal Code',
            'phone' => 'Phone',
            'telp' => 'Telp',
            'whatsapp' => 'Whatsapp',
            'email' => 'Email',
            'npwp' => 'NPWP',
            'npwp_nama' => 'Nama di NPWP',
            'note' => 'Catatan',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getFullname()
    {
        return $this->name . ' ( ' . $this->getTypeString() . ' )';
    }


    public static function getTypeList()
    {
        return [
            self::TYPE_CUSTOMER => 'Customer',
            self::TYPE_VENDOR => 'Vendor',
            self::TYPE_STAFF => 'Staff',
            self::TYPE_SALES => 'Sales',
        ];
    }

    public function  getTypeString()
    {
        return self::getTypeList()[$this->type];
    }

    /**
     * Gets query for [[PurchaseOrder]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPurchases()
    {
        return $this->hasMany(PurchaseOrder::className(), ['contact_id' => 'id']);
    }

    /**
     * Gets query for [[Sales]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSales()
    {
        return $this->hasMany(Sales::className(), ['contact_id' => 'id']);
    }
}
