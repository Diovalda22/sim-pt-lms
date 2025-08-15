<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\PenerimaanBarang;

/**
 * PenerimaanBarangSearch represents the model behind the search form of `app\models\PenerimaanBarang`.
 */
class PenerimaanBarangSearch extends PenerimaanBarang
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'contact_id', 'purchase_order_id', 'created_by', 'updated_by', 'faktur_pembelian_id', 'status'], 'integer'],
            [['no', 'date', 'no_surat_jalan', 'nama_pengirim', 'no_hp_pengirim', 'note', 'file', 'created_at', 'updated_at'], 'safe'],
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
        $query = PenerimaanBarang::find();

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
            'status' => $this->status,
            'purchase_order_id' => $this->purchase_order_id,
            'faktur_pembelian_id' => $this->faktur_pembelian_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'no', $this->no])
            ->andFilterWhere(['like', 'no_surat_jalan', $this->no_surat_jalan])
            ->andFilterWhere(['like', 'nama_pengirim', $this->nama_pengirim])
            ->andFilterWhere(['like', 'no_hp_pengirim', $this->no_hp_pengirim])
            ->andFilterWhere(['like', 'note', $this->note])
            ->andFilterWhere(['like', 'file', $this->file]);

        return $dataProvider;
    }
}
