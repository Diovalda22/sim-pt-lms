<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\FakturPembelianPayment;

/**
 * FakturPembelianPaymentSearch represents the model behind the search form of `app\models\FakturPembelianPayment`.
 */
class FakturPembelianPaymentSearch extends FakturPembelianPayment
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'faktur_pembelian_id', 'contact_id', 'method', 'status', 'amount'], 'integer'],
            [['no', 'date', 'note', 'file'], 'safe'],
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
        $query = FakturPembelianPayment::find();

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
            'faktur_pembelian_id' => $this->faktur_pembelian_id,
            'contact_id' => $this->contact_id,
            'status' => $this->status,
            'date' => $this->date,
            'method' => $this->method,
            'amount'=>$this->amount
        ]);

        $query->andFilterWhere(['like', 'no', $this->no])
            ->andFilterWhere(['like', 'note', $this->note])
            ->andFilterWhere(['like', 'file', $this->file]);

        return $dataProvider;
    }
}
