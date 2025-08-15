<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\FakturPenjualanPayment;

/**
 * FakturPenjualanPaymentSearch represents the model behind the search form of `app\models\FakturPenjualanPayment`.
 */
class FakturPenjualanPaymentSearch extends FakturPenjualanPayment
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'faktur_penjualan_id', 'contact_id', 'method', 'created_by', 'updated_by', 'status', 'kas_id'], 'integer'],
            [['no', 'date', 'note', 'file', 'created_at', 'updated_at'], 'safe'],
            [['amount'], 'number'],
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
    public function search($params)
    {
        $query = FakturPenjualanPayment::find();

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
            'faktur_penjualan_id' => $this->faktur_penjualan_id,
            'contact_id' => $this->contact_id,
            'status' => $this->status,
            'kas_id' => $this->kas_id,
            'date' => $this->date,
            'method' => $this->method,
            'amount' => $this->amount,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'no', $this->no])
            ->andFilterWhere(['like', 'note', $this->note])
            ->andFilterWhere(['like', 'file', $this->file]);

        return $dataProvider;
    }
}
