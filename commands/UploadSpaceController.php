<?php

namespace app\commands;

use Aws\S3\S3Client;
use yii\console\Controller;

class UploadSpaceController extends Controller
{

    public function actionIndex($file_name, $file_path)
    {

        $bucket = "PTLMS";

        $file_path = \Yii::getAlias($file_path);

// settings
        $client_upload = new S3Client([
            'version' => 'latest',
            'region' => 'sgp1',
            'endpoint' => 'https://visionicbackup.sgp1.digitaloceanspaces.com',
            'base_url' => 'https://visionicbackup.sgp1.digitaloceanspaces.com',
            'use_path_style_endpoint' => false,
            'credentials' => [
                'key' => 'DO801XVG4GARJUWKYKQG',
                'secret' => 'bE3mKIWd3c6rjRr9+Q4n24RIc1RVqm8oWwKUiXZuHr8',
            ],
        ]);

        $data = file_get_contents($file_path);

        // upload file to s3 space
        $result = $client_upload->putObject([
            'Bucket' => $bucket,
            'Key' => $file_name,
            'Body' => $data,
            'ACL' => 'private',
        ]);

        // get count of files in s3 space

        $client = new S3Client([
            'version' => 'latest',
            'region' => 'sgp1',
            'endpoint' => 'https://sgp1.digitaloceanspaces.com',
            'base_url' => 'https://sgp1.digitaloceanspaces.com',
            'use_path_style_endpoint' => false,
            'credentials' => [
                'key' => 'DO801XVG4GARJUWKYKQG',
                'secret' => 'bE3mKIWd3c6rjRr9+Q4n24RIc1RVqm8oWwKUiXZuHr8',
            ],
        ]);

        $contents = $client->ListObjects([
            'Bucket' => "visionicbackup",
            "Prefix" => "PTLMS/",
        ]);

        $result = $contents->toArray();

        echo "Total files in space: " . count($result['Contents']) . "\n";

        // remove file except the 10 newest files
        $files = $result['Contents'];

        // remove files key = "PTLMS/"
        $files = array_filter($files, function ($file) {
            return $file['Key'] != "PTLMS/";
        });

        // Sort Last Modified newest to oldest
        usort($files, function ($a, $b) {
            return strtotime($b['LastModified']) - strtotime($a['LastModified']);
        });

        foreach ($files as $k => $file) {
            if ($k < 14) {
                continue;
            }

            $del = $client->DeleteObject([
                'Bucket' => "visionicbackup",
                'Key' => $file['Key'],
            ]);

//            print_r($del);

            echo "Deleted file: " . $file['Key'] . "\n";
        }

        echo "Success\n";
    }

}