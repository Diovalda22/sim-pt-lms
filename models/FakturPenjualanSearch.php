<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\FakturPenjualan;

/**
 * FakturPenjualanSearch represents the model behind the search form of `app\models\FakturPenjualan`.
 */
class FakturPenjualanSearch extends FakturPenjualan
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'contact_id', 'status_payment', 'created_by', 'updated_by'], 'integer'],
            [['no', 'date', 'due_date', 'note', 'ref',  'created_at', 'updated_at'], 'safe'],
            [['sub_amount', 'tax_percent', 'tax_total', 'discount', 'amount', 'amount_paid'], 'number'],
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
        $query = FakturPenjualan::find();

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


        $date = $this->date;
        if($date){
            $date = explode(' to ', $date);
            $query->andFilterWhere(['between', 'date', $date[0], $date[1]]);
        }

        $due_date = $this->due_date;
        if($due_date){
            $due_date = explode(' to ', $due_date);
            $query->andFilterWhere(['between', 'due_date', $due_date[0], $due_date[1]]);
        }


        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'contact_id' => $this->contact_id,
            'sub_amount' => $this->sub_amount,
            'tax_percent' => $this->tax_percent,
            'tax_total' => $this->tax_total,
            'discount' => $this->discount,
            'amount' => $this->amount,
            'amount_paid' => $this->amount_paid,
            'status_payment' => $this->status_payment,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'no', $this->no])
            ->andFilterWhere(['like', 'note', $this->note])
            ->andFilterWhere(['like', 'ref', $this->ref]);

        return $dataProvider;
    }
}
