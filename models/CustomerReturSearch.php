<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CustomerRetur;

/**
 * CustomerReturSearch represents the model behind the search form of `app\models\CustomerRetur`.
 */
class CustomerReturSearch extends CustomerRetur
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'faktur_penjualan_id', 'jenis_pajak_id', 'contact_id', 'created_by', 'updated_by', 'status'], 'integer'],
            [['date', 'no', 'created_at', 'updated_at'], 'safe'],
            [['retur_amount', 'ganti_amount_cash', 'ganti_amount_product', 'ganti_amount', 'tax_percent', 'tax_total', 'amount'], 'number'],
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
        $query = CustomerRetur::find();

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
            'date' => $this->date,
            'faktur_penjualan_id' => $this->faktur_penjualan_id,
            'retur_amount' => $this->retur_amount,
            'ganti_amount_cash' => $this->ganti_amount_cash,
            'ganti_amount_product' => $this->ganti_amount_product,
            'ganti_amount' => $this->ganti_amount,
            'jenis_pajak_id' => $this->jenis_pajak_id,
            'tax_percent' => $this->tax_percent,
            'tax_total' => $this->tax_total,
            'amount' => $this->amount,
            'contact_id' => $this->contact_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'no', $this->no]);

        return $dataProvider;
    }
}
