<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
$json = <<<'JSON'
{
	"launcher_version": 55,
	"launcher_url": "{FILES_URL}/launcher_space.apk",
	"launcher_path": "/storage/emulated/0/Android/data/ru.edgar.space/files/launcher_space.apk",
	"launcher_name": "/launcher_space.apk",
	"isTest": true,
	"test_api": true,
        "api": "{API_URL}/main.php?edgar=1829top09",
	"archives": [
        {
            "type": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb",
			"zip_path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/archive_txd1.zip",
            "size": 545036062,
            "urls": "{FILES_URL}/archive_txd1.zip",
			"paths": [
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/gta_int"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/gta3"
				}
			]
        },
		{
            "type": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb",
			"zip_path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/archive_txd2.zip",
            "size": 269290690,
            "urls": "{FILES_URL}/archive_txd2.zip",
			"paths": [
				
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/gui"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/menu"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/mobile"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/player"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/radar"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/samp"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/txd"
				}
			]
        },
		{
            "type": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb",
			"zip_path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/archive_img1.zip",
            "size": 350976000,
            "urls": "{FILES_URL}/archive_img1.zip",
			"paths": [
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/gta_int.img"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/player.img"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/samp.img"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/SAMPCOL.img"
				}
			]
        },
		{
            "type": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb",
			"zip_path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/archive_img2.zip",
            "size": 648009728,
            "urls": "{FILES_URL}/archive_img2.zip",
			"paths": [
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/texdb/gta3.img"
				}
			]
        },
        {
            "type": "/storage/emulated/0/Android/data/ru.edgar.space/files",
			"zip_path": "/storage/emulated/0/Android/data/ru.edgar.space/files/archive_lite.zip",
            "size": 158215375,
            "urls": "{FILES_URL}/archive_lite.zip",
			"paths": [
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/data"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/models"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/SPACE"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/anim"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/audio"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/fonts"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/loader"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/Text"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/Textures"
				}
			]
        },
        {
            "type": "/storage/emulated/0/Android/data/ru.edgar.space/files",
			"zip_path": "/storage/emulated/0/Android/data/ru.edgar.space/files/archive_config.zip",
            "size": 733232,
            "urls": "{FILES_URL}/archive_config.zip",
			"paths": [
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/Adjustable.cfg"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/gta_sa.set"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/GTASAMP10.b"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/gtasatelem.set"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/stream.ini"
				},
				{
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/version.txt"
				},
                                {
					"path": "/storage/emulated/0/Android/data/ru.edgar.space/files/CINFO.BIN"
				}
			]
        }
    ],
	"deleted": [
	]
}
JSON;
echo str_replace(['{FILES_URL}','{API_URL}'], [FILES_URL, API_URL], $json);
