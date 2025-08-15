<?php

namespace app\models;

use app\models\TransaksiKas;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * TransaksiKasSearch represents the model behind the search form of `app\models\TransaksiKas`.
 */
class TransaksiKasSearch extends TransaksiKas
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'kas_id','contact_id', 'type','is_withdraw', 'kategori_transaksi_id'], 'integer'],
            [['date', 'note', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'safe'],
            [['total'], 'number'],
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
        $query = TransaksiKas::find();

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

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'kas_id' => $this->kas_id,
            'contact_id' => $this->contact_id,
//            'date' => $this->date,
            'total' => $this->total,
            'type' => $this->type,
            'is_withdraw' => $this->is_withdraw,
            'kategori_transaksi_id' => $this->kategori_transaksi_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'note', $this->note]);

        return $dataProvider;
    }
    public function searchByKasId($id, $params)
    {
        $query = TransaksiKas::find()->where(['kas_id'=>$id]);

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


        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
//            'date' => $this->date,
            'contact_id' => $this->contact_id,
            'total' => $this->total,
            'type' => $this->type,
            'is_withdraw' => $this->is_withdraw,
            'kategori_transaksi_id' => $this->kategori_transaksi_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'note', $this->note]);

        return $dataProvider;
    }


    public function searchByKategoriTransaksiId($id, $params)
    {
        $kategoriTransaksi = KategoriTransaksi::findOne($id);
        if(!$kategoriTransaksi){
            return null;
        }

        if($kategoriTransaksi->children) {
            $list_child_id =$kategoriTransaksi->getListChildId();
            $query = TransaksiKas::find()->where(['kategori_transaksi_id' => $list_child_id]);
        }else{
            $query = TransaksiKas::find()->where(['kategori_transaksi_id' => $id]);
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
        $date = $this->date;
        if($date){
            $date = explode(' to ', $date);
            $query->andFilterWhere(['between', 'date', $date[0], $date[1]]);
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
//            'date' => $this->date,
            'contact_id' => $this->contact_id,
            'kategori_transaksi_id' => $this->kategori_transaksi_id,
            'total' => $this->total,
            'type' => $this->type,
            'is_withdraw' => $this->is_withdraw,
            'kas_id' => $this->kas_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'note', $this->note]);

        return $dataProvider;
    }
}
