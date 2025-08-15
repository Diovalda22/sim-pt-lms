<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Batch;

/**
 * BatchSearch represents the model behind the search form of `app\models\Batch`.
 */
class BatchSearch extends Batch
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'product_id', 'gudang_id', 'lokasi_id'], 'integer'],
            [['date', 'no', 'expired_date'], 'safe'],
            [['qty', 'harga_beli'], 'number'],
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
        $query = Batch::find();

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
            'product_id' => $this->product_id,
            'gudang_id' => $this->gudang_id,
            'lokasi_id' => $this->lokasi_id,
            'date' => $this->date,
            'expired_date' => $this->expired_date,
            'qty' => $this->qty,
            'harga_beli' => $this->harga_beli,
        ]);

        $query->andFilterWhere(['like', 'no', $this->no]);

        return $dataProvider;
    }
}
