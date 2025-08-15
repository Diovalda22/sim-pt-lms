<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ProductSearch represents the model behind the search form of `app\models\Product`.
 */
class ProductSearch extends Product
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'type', 'product_category_id', 'unit_id', ], 'integer'],
            [['sku', 'name', 'description', 'created_at', 'updated_at'], 'safe'],
            [['sale_price', 'buy_price'], 'number'],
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
        $query = Product::find();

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
            'sale_price'          => $this->sale_price,
            'buy_price'           => $this->buy_price,
            'product_category_id' => $this->product_category_id,
            'unit_id'             => $this->unit_id,
            'created_at'          => $this->created_at,
            'updated_at'          => $this->updated_at,
            'type'          => $this->type,
        ]);

        $query->andFilterWhere(['like', 'sku', $this->sku])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
    public function searchNoLimit($params)
    {
        $query = Product::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination'=>false
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'sale_price'          => $this->sale_price,
            'buy_price'           => $this->buy_price,
            'product_category_id' => $this->product_category_id,
            'unit_id'             => $this->unit_id,
            'created_at'          => $this->created_at,
            'updated_at'          => $this->updated_at,
            'type'          => $this->type,
        ]);

        $query->andFilterWhere(['like', 'sku', $this->sku])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'description', $this->description]);


        return $dataProvider;
    }

    public function searchByCategory($id, $params)
    {
        $query = Product::find()
            ->where(['product_category_id' => $id]);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id'                  => $this->id,
            'sale_price'          => $this->sale_price,
            'buy_price'           => $this->buy_price,
            'unit_id'             => $this->unit_id,
            'created_at'          => $this->created_at,
            'updated_at'          => $this->updated_at,
            'type'          => $this->type,
        ]);

        $query->andFilterWhere(['like', 'sku', $this->sku])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }

    public function searchByGudang($id, $params)
    {
        $query = Product::find()
            ->where('EXISTS (SELECT * FROM batch WHERE product_id = product.id AND gudang_id=:id)', [
                ":id"=>$id
            ]);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id'                  => $this->id,
            'sale_price'          => $this->sale_price,
            'buy_price'           => $this->buy_price,
            'unit_id'             => $this->unit_id,
            'created_at'          => $this->created_at,
            'updated_at'          => $this->updated_at,
            'type'          => $this->type,
        ]);

        $query->andFilterWhere(['like', 'sku', $this->sku])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
