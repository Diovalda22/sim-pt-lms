<?php

namespace app\models;

use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "kategori_pengeluaran".
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property int $type
 * @property int|null $parent_id
 * @property string|null $note
 *
 * @property TransaksiKas[] $transaksiKas
 * @property KategoriTransaksi $parent
 * @property KategoriTransaksi[] $children
 */
class KategoriTransaksi extends \yii\db\ActiveRecord
{

    const TYPE_PENDAPATAN = 0;
    const TYPE_PENGELUARAN = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kategori_transaksi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'type', 'code'], 'required'],
            [['type', 'parent_id'], 'integer'],
            [['note'], 'string'],
            [['code'], 'unique'],
            [['code'], 'string', 'max' => 10],
            [['name'], 'string', 'max' => 200],
            ['parent_id', 'validateParentId']
        ];
    }

    public function validateParentId()
    {
        // check if exists
        if ($this->parent_id) {
            $parent = self::findOne($this->parent_id);
            if (!$parent) {
                $this->addError('parent_id', 'Parent not found');
            }

            // check if parent is same type with current type
            if ($parent->type != $this->type) {
                $this->addError('parent_id', 'Parent type must be same with current type');
            }

            // check if parent is not same with current id
            if ($parent->id == $this->id) {
                $this->addError('parent_id', 'Parent cannot be same with current id');
            }

            // check if parent has transaction
            if ($parent->getTransaksiKas()->count() > 0) {
                echo $parent->id;exit();
                $this->addError('parent_id', 'Parent has transaction. System cannot move this category to parent with transaction');
            }

            // check if parent is not child of current id
            $children = $parent->getChildren()->all();
            $childrenId = [];
            foreach ($children as $child) {
                $childrenId[] = $child->id;
            }
            if (in_array($this->id, $childrenId)) {
                $this->addError('parent_id', 'Parent cannot be child of current id');
            }
        }
    }

    public function getFullname()
    {
        return ($this->type == self::TYPE_PENDAPATAN ? 'Income - ' : 'Expense - ') . $this->name;
    }

    public function getSumTransaksiKas()
    {
        if($this->children){
            $sum = 0;
            foreach ($this->children as $child){
                $sum += $child->getSumTransaksiKas();
            }
            return $sum;
        }else {
            return $this->getTransaksiKas()->sum('total');
        }
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'note' => 'Note',
            'parent_id' => 'Parent',
            'code' => 'Code',
        ];
    }

    /**
     * Gets query for [[TransaksiKas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransaksiKas()
    {
        return $this->hasMany(TransaksiKas::className(), ['kategori_transaksi_id' => 'id']);
    }

    public function getParent()
    {
        return $this->hasOne(KategoriTransaksi::className(), ['id' => 'parent_id']);
    }

    public function getChildren()
    {
        return $this->hasMany(KategoriTransaksi::className(), ['parent_id' => 'id']);
    }


    public static function listParent($type, $current_id = null)
    {
        $list_kategori = [];
        $query = KategoriTransaksi::find();
        if ($current_id) {
            $query->andWhere(['<>', 'id', $current_id]);
        }

        $query->andWhere(['type' => $type])
            ->andWhere('parent_id IS NULL');

        // loop until 4 level
        foreach ($query->all() as $kategori) {
            /* @var $kategori KategoriTransaksi */
            $list_kategori[$kategori->id] = $kategori->code.' | '.$kategori->name;
            foreach ($kategori->children as $child1) {
                $list_kategori[$child1->id] = '-- ' . $child1->code.' | '.$child1->name;
                foreach ($child1->children as $child2) {
                    $list_kategori[$child2->id] = '---- ' . $child2->code.' | '.$child2->name;
                    foreach ($child2->children as $child3) {
                        $list_kategori[$child3->id] = '------ ' . $child3->code.' | '.$child3->name;
                    }
                }
            }
        }

        return $list_kategori;
    }

    public function getListChildId()
    {
        $ids = [];
        foreach ($this->children as $child) {
            $ids[] = $child->id;
            $ids = ArrayHelper::merge($ids, $child->getListChildId());
        }
        return $ids;
    }
    public function getListChildIdName()
    {
        $ids = [];
        foreach ($this->children as $child) {
            $ids[$child->id] = $child->code.' - '.$child->name;
            $ids = ArrayHelper::merge($ids, $child->getListChildId());
        }
        return $ids;
    }

    public function isLevel4()
    {
        if($this->parent && $this->parent->parent && $this->parent->parent->parent){
            return true;
        }
        return false;
    }

    public function isLevel3()
    {
        if($this->parent && $this->parent->parent && !$this->parent->parent->parent){
            return true;
        }
        return false;
    }

    public function isLevel2()
    {
        if($this->parent && !$this->parent->parent){
            return true;
        }
        return false;
    }
    public function isLevel1()
    {
        if(!$this->parent) return true;
        return false;
    }
}
