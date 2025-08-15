<?php

use yii\db\Migration;

/**
 * Class m220507_123740_kas_dan_pengeluaran
 */
class m220507_123740_kas_dan_pengeluaran extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('kas', [
            'id'=>$this->primaryKey(),
            'name'=>$this->char(200)->unique()->notNull(),
            'note'=>$this->text()
        ]);

        $this->batchInsert('kas', [
            'name',
        ], [
            ['Kas'],
            ['Bank'],
        ]);

        $this->createTable('kategori_pengeluaran', [
            'id'=>$this->primaryKey(),
            'name'=>$this->char(200)->unique()->notNull(),
            'note'=>$this->text()
        ]);

        $this->batchInsert('kategori_pengeluaran', [
            'name',
        ], [
            ['Umum'],
            ['Konsumsi'],
            ['Transportasi'],
            ['Gaji'],
            ['Fee'],
            ['Promosi'],
        ]);

        $this->createTable('transaksi_kas', [
            'id'=>$this->primaryKey(),
            'kas_id'=>$this->integer()->notNull(),
            'date'=>$this->date()->notNull(),
            'total'=>$this->decimal(16,2)->notNull(),
            'type'=>$this->integer()->notNull(),
            'is_pengeluaran'=>$this->integer()->defaultValue(0),
            'is_withdraw'=>$this->integer()->defaultValue(0),
            'kategori_pengeluaran_id'=>$this->integer()->null(),
            'note'=>$this->text(),
            'created_at'=>$this->dateTime(),
            'updated_at'=>$this->dateTime(),
            'created_by'=>$this->dateTime(),
            'updated_by'=>$this->dateTime(),
        ]);

        $this->addForeignKey(
            'fk-transaksi_kas-kas_id',
            'transaksi_kas',
            'kas_id',
            'kas',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-transaksi_kas-kategori_pengeluaran_id',
            'transaksi_kas',
            'kategori_pengeluaran_id',
            'kategori_pengeluaran',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220507_123740_kas_dan_pengeluaran cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220507_123740_kas_dan_pengeluaran cannot be reverted.\n";

        return false;
    }
    */
}
