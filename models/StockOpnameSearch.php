<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\StockOpname;

/**
 * StockOpnameSearch represents the model behind the search form of `app\models\StockOpname`.
 */
class StockOpnameSearch extends StockOpname
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'gudang_id', 'status'], 'integer'],
            [['no', 'date', 'penanggung_jawab_nama', 'penanggung_jawab_no_hp', 'note'], 'safe'],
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
        $query = StockOpname::find();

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
            'date' => $this->date,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'no', $this->no])
            ->andFilterWhere(['like', 'penanggung_jawab_nama', $this->penanggung_jawab_nama])
            ->andFilterWhere(['like', 'penanggung_jawab_no_hp', $this->penanggung_jawab_no_hp])
            ->andFilterWhere(['like', 'note', $this->note]);

        return $dataProvider;
    }
}
