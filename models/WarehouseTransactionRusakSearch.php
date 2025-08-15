<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\WarehouseTransactionRusak;

/**
 * WarehouseTransactionRusakSearch represents the model behind the search form of `app\models\WarehouseTransactionRusak`.
 */
class WarehouseTransactionRusakSearch extends WarehouseTransactionRusak
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'gudang_id', 'product_id', 'type', 'created_by', 'updated_by'], 'integer'],
            [['no', 'date', 'note', 'created_at', 'updated_at'], 'safe'],
            [['qty'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($gudang_id, $params)
    {
        $query = WarehouseTransactionRusak::find()->where(['gudang_id'=>$gudang_id]);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'gudang_id' => $this->gudang_id,
            'product_id' => $this->product_id,
            'date' => $this->date,
            'type' => $this->type,
            'qty' => $this->qty,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'no', $this->no])
            ->andFilterWhere(['like', 'note', $this->note]);

        return $dataProvider;
    }
}
