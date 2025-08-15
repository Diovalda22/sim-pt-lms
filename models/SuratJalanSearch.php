<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\SuratJalan;

/**
 * SuratJalanSearch represents the model behind the search form of `app\models\SuratJalan`.
 */
class SuratJalanSearch extends SuratJalan
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'contact_id', 'faktur_penjualan_id', 'status', 'created_by', 'updated_by'], 'integer'],
            [['no', 'date', 'nama_pengirim', 'no_hp_pengirim', 'nama_penerima', 'no_hp_penerima', 'note', 'created_at', 'updated_at', 'type'], 'safe'],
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
    public function search($params, $all = true)
    {
        $query = SuratJalan::find();

        if(!$all){
            $query->where('faktur_penjualan_id IS NULL');
        }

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
            'contact_id' => $this->contact_id,
            'faktur_penjualan_id' => $this->faktur_penjualan_id,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'type' => $this->type,
        ]);

        $query->andFilterWhere(['like', 'no', $this->no])
            ->andFilterWhere(['like', 'nama_pengirim', $this->nama_pengirim])
            ->andFilterWhere(['like', 'no_hp_pengirim', $this->no_hp_pengirim])
            ->andFilterWhere(['like', 'nama_penerima', $this->nama_penerima])
            ->andFilterWhere(['like', 'no_hp_penerima', $this->no_hp_penerima])
            ->andFilterWhere(['like', 'note', $this->note]);

        return $dataProvider;
    }
}
