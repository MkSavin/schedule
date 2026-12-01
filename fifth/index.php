<?php require_once __DIR__ . '/../includes/schedule.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>ПРИ-117 - расписание пятого семестра</title>
	<link rel="icon" href="img/icon.ico">
	<meta property="og:title" content="ПРИ-117 - расписание пятого семестра">
	<meta property="og:description" content="Интеграктивное расписание пятого семестра группы ПРИ-117 института ИТиР ВлГУ">
	<meta property="og:image" content="img/ogimg.png">
	<meta property="og:type" content="article">
	<meta property="og:url" content="//dl.mksavin.ru/schedule/fifth/">
</head>
<body>
	<link rel="stylesheet" href="engine/css.php?p=perfectscrollbar">
	<div class="overlay" id="modal_files">
		<span class="close">
			<img src="img/close.png" alt="" width="32" height="32">
			<span>Кликните вне окна чтобы закрыть</span>
		</span>
		<div class="modal right">
			<div class="title">Файлы</div>
			<div class="container ps">
			<?php
			// Сканируем папку
			$downloadDir = __DIR__ . '/dl/';
			$files = is_dir($downloadDir) ? (scandir($downloadDir) ?: []) : [];

			// Проходимся по файлам
			foreach ($files as $file) {
				if ($file[0] === '.' || !is_file($downloadDir . $file)) {
					continue;
				}

				// Запоминаем название файла с родн. кодировкой
				$_file = $file;
				// Меняем кодировку
				$file = Encoding::ToUTF8($file);

				// Данные о файле
				$filedata = explode(".", $file);

				// Получаем тип и название. PHP очень плохо определяет стандартными методами тип файла
				$type = $filedata[count($filedata)-1];
				if(is_array($filedata))
					unset($filedata[count($filedata)-1]);
				$name = implode(".", $filedata);

				if(!$type)
					$type = "";

				// Инициализация
				$image = false;
				$contents = false;
				$type_r = strtoupper($type);
				$contentstyle = "";
				$link = "";
				$nosize = false;

				// Получаем данные по типам
				switch($type) {
					case "png":
					case "jpg":
					case "svg":
					case "gif":
						$image = $file;
						break;

					case "link":
						$contents = Encoding::ToUTF8(file_get_contents($downloadDir . $_file) ?: '');
						$link = trim($contents);
						$contents = mb_substr($contents, 0, 150, 'UTF-8');
						$type_r = "ССЫЛКА";
						$nosize = true;
					break;

					case "txt":
						$contents = Encoding::ToUTF8(file_get_contents($downloadDir . $_file) ?: '');
						$contents = mb_substr($contents, 0, 150, 'UTF-8');
						$type_r = "ТЕКСТ";
						break;

					case "cs":
						$type_r = "C#";
						break;

					case "pas":
						$type_r = "ПАСКАЛЬ";
						break;

					case "pdf":
						$type_r = "PDF";
						break;

					case "doc":
					case "docx":
						$type_r = "W";
						break;
				}

				if($image) {
					$contentstyle = ' style="background: url(dl/'.rawurlencode($image).') no-repeat center/cover!important"';
					$image = " ";
				}

				if(!$image && file_exists(__DIR__ . "/img/filetypes/".$type.".png"))
					$image = "img/filetypes/".$type.".png";

				if(file_exists(__DIR__ . "/img/filetypes/".$type."_white.png"))
					$image_white = "img/filetypes/".$type."_white.png";
				else
					$image_white = $image;

				$filesize = filesize($downloadDir . $_file);

				$filesize_suffix = ["Б", "КБ", "МБ", "ГБ", "ТБ", "ПБ"];
				$i = 0;

				while ($filesize > 1024) {
					$filesize = intval($filesize / 1024 * 10) / 10;
					$i++;
				}

				$filesize_s = $filesize." ".$filesize_suffix[$i];

			?>
				<a href="<?=escapeHtml(preg_match('~^https?://~i', $link) ? $link : 'dl/' . rawurlencode($file))?>" download="<?=escapeHtml($file)?>" class="file dl <?=escapeHtml($type)?>">
					<div class="content"<?=$contentstyle?>>
						<?php if(!$contents){?>
						<img src="<?=escapeHtml($image)?>" class="unhovered" alt="">
						<img src="<?=escapeHtml($image_white)?>" class="hovered" alt="">
						<?php }?>
						<?php if(!$nosize){?>
						<span class="info">
							<span class="fl_l"></span>
							<span class="fl_r"><img src="img/download.svg" alt="" width="10"> <?=$filesize_s?></span>
						</span>
						<?php }?>
						<span class="text">
							<?=escapeHtml($contents)?>
						</span>
					</div>
					<div class="data">
						<span class="type"><?=escapeHtml($type_r)?></span>
						<span class="title"><?=escapeHtml($name)?></span>
					</div>
				</a>
			<?php }?>
			<?php if(count($files) == 0){?>
				Файлов, приложенных к сайту, нет
			<?php }?>
			</div>
		</div>
	</div>
	<header>
		<div class="fl_l">
			<div class="belonging">
				<h2>3 КУРС</h2>
				<b>5 СЕМЕСТР</b>
			</div>
		</div>
		<?php /*
		<div class="fl_r">
			<div class="dates"><a href="#">&lt; 1 сент</a> - <a href="#">31 дек &gt;</a></div>
		</div>
		*/?>
		<div class="fl_r">
			<a href="#" onclick="$('#modal_files').fadeIn(200);return false" class="modal_files_openicon"><span>Файловое хранилище</span><img src="img/folder.svg" alt=""></a>
		</div>
		<center class="group">
			<h1>ПРИ-117</h1>
			<b>ИИТиР</b>
		</center>
	</header>
	<main style="height:calc(100% - 175px)">
		<table>
			<tr>
				<th width="12%">Время</th>
				<th width="17.6%">Понедельник</th>
				<th width="17.6%">Вторник</th>
				<th width="17.6%">Среда</th>
				<th width="17.6%">Четверг</th>
				<th width="17.6%">Пятница</th>
			</tr>
			<tr class="first">
				<td class="dtime"><span class="time">8:30 - 10:00</span></td>
				<td class="mon splitted">
					<div class="num pe">
						<div class="sb">
							<div>1</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">A/Б</div>
							<div class="couple_name">Физ-ра</div>
						</div>
					</div>
					<div class="denum lection">
						<div class="sb">
							<div>1</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">A/Б <span>404-2</span></div>
							<div class="couple_name">Эконом.</div>
							<div class="teacher">Вахромеева</div>
						</div>
					</div>
				</td>
				<td class="tue"></td>
				<td class="wed splitted">
					<div class="invisible">
						<div class="sb">
							<div></div>
							<div class="bottom"></div>
						</div>
						<div class="rsb">
							<div class="group-location"> <span></span></div>
							<div class="couple_name"></div>
							<div class="teacher"></div>
						</div>
					</div>
					<div class="denum lection">
						<div class="sb">
							<div>1</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>213-3</span></div>
							<div class="couple_name">ТП</div>
							<div class="teacher">Вершинин</div>
						</div>
					</div>
				</td>
				<td class="thu"></td>
				<td class="fri splitted">
					<div class="num practice">
						<div class="sb">
							<div>1</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>418-2</span></div>
							<div class="couple_name">ТП</div>
							<div class="teacher">Вершинин</div>
						</div>
					</div>
					<div class="denum practice">
						<div class="sb">
							<div>1</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name">РПС</div>
							<div class="teacher">Тимофеев</div>
						</div>
					</div>
				</td>
			</tr>
			<tr>
				<td class="timeout" colspan="6">10:00 - 10:20  ПЕРЕМЕНА</td>
			</tr>
			<tr class="second">
				<td class="dtime"><span class="time">10:20 - 11:50</span></td>
				<td class="mon splitted">
					<div class="num lection">
						<div class="sb">
							<div>2</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">A/Б <span>314-3</span></div>
							<div class="couple_name">ИСИС</div>
							<div class="teacher">Левковский</div>
						</div>
					</div>
					<div class="denum lection">
						<div class="sb">
							<div>2</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">A/Б <span>314-3</span></div>
							<div class="couple_name">Инфосети</div>
							<div class="teacher">Салех</div>
						</div>
					</div>
				</td>
				<td class="tue">
					<div class="num denum lection">
						<div class="sb">
							<div>2</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name">Интер. граф. сист.</div>
							<div class="teacher">Монахова Г.Е.</div>
						</div>
					</div>
				</td>
				<td class="wed">
					<div class="num denum lection">
						<div class="sb">
							<div>2</div>
						</div>
						<div class="rsb">
							<div class="group-location">A/Б <span>213-3</span></div>
							<div class="couple_name">Мат. модел. граф. об.</div>
							<div class="teacher">Жигалов И.Е.</div>
						</div>
					</div>
				</td>
				<td class="thu splitted">
					<div class="invisible">
						<div class="sb">
							<div></div>
							<div class="bottom"></div>
						</div>
						<div class="rsb">
							<div class="group-location"> <span></span></div>
							<div class="couple_name"></div>
							<div class="teacher"></div>
						</div>
					</div>
					<div class="denum practice">
						<div class="sb">
							<div>2</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>433-3</span></div>
							<div class="couple_name">Эконом.</div>
							<div class="teacher">Вахромеева</div>
						</div>
					</div>
				</td>
				<td class="fri">
					<div class="num denum lection">
						<div class="sb">
							<div>2</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name">РПС</div>
							<div class="teacher">Тимофеев А.А.</div>
						</div>
					</div>
				</td>
			</tr>
			<tr>
				<td class="timeout" colspan="6">11:50 - 12:10  ПЕРЕМЕНА</td>
			</tr>
			<tr class="third">
				<td class="dtime"><span class="time">12:10 - 13:40</span></td>
				<td class="mon splitted">
					<div class="red num lab">
						<div class="sb">
							<div>3</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">А <span>404а-2</span></div>
							<div class="couple_name">ИСИС</div>
							<div class="teacher">Левковский</div>
						</div>
					</div>
					<div class="purple denum lab">
						<div class="sb left">
							<div>3</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">Б <span>404а-2</span></div>
							<div class="couple_name">ИСИС</div>
							<div class="teacher">Левковский</div>
						</div>
					</div>
				</td>
				<td class="tue long-2 splitted">
					<div class="purple num lab">
						<div class="sb">
							<div>3</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">Б <span>404а-2</span></div>
							<div class="couple_name">Инфосети</div>
							<div class="teacher">Спирин</div>
						</div>
					</div>
					<div class="red denum lab">
						<div class="sb left">
							<div>3</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А <span>404а-2</span></div>
							<div class="couple_name">Инфосети</div>
							<div class="teacher">Спирин</div>
						</div>
					</div>
				</td>
				<td class="wed">
					<div class="num denum pe">
						<div class="sb">
							<div>3</div>
						</div>
						<div class="rsb">
							<div class="group-location">A/Б</div>
							<div class="couple_name">Физическая культура</div>
						</div>
					</div>
				</td>
				<td class="splitted thu">
					<div class="green num denum parallel lab">
						<div class="sb left">
							<div>3</div>
							<div class="bottom">п</div>
						</div>
						<div class="rsb">
							<div class="group-location"><span class="group-marker" group-num="А" group-denum="Б">А</span> <span>213-3</span></div>
							<div class="couple_name">ММГО</div>
							<div class="teacher">Жигалов</div>
						</div>
					</div>
					<div class="green num denum parallel lab">
						<div class="sb">
							<div>3</div>
							<div class="bottom">п</div>
						</div>
						<div class="rsb">
							<div class="group-location"><span class="group-marker" group-num="Б" group-denum="А">Б</span> <span>314-3</span></div>
							<div class="couple_name">ИГС</div>
							<div class="teacher">Монахова</div>
						</div>
					</div>
				</td>
				<td class="fri splitted">
					<div class="red num lab">
						<div class="sb">
							<div>3</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">А <span>424-2</span></div>
							<div class="couple_name">ТП</div>
							<div class="teacher">Вершинин</div>
						</div>
					</div>
					<div class="purple denum lab">
						<div class="sb">
							<div>3</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">Б <span>424-2</span></div>
							<div class="couple_name">ТП</div>
							<div class="teacher">Вершинин</div>
						</div>
					</div>
				</td>
			</tr>
			<tr>
				<td class="timeout" colspan="6">13:40 - 14:00  ПЕРЕМЕНА</td>
			</tr>
			<tr class="fourth">
				<td class="dtime"><span class="time">14:00 - 15:30</span></td>
				<td class="mon"></td>
				<td class="tue"></td>
				<td class="wed"></td>
				<td class="thu splitted">
					<div class="green num denum parallel lab">
						<div class="sb left">
							<div>4</div>
							<div class="bottom">п</div>
						</div>
						<div class="rsb">
							<div class="group-location"><span class="group-marker" group-num="А" group-denum="Б">А</span> <span>418-2</span></div>
							<div class="couple_name">РПС</div>
							<div class="teacher">Трифонов</div>
						</div>
					</div>
					<div class="green num denum parallel lab">
						<div class="sb">
							<div>4</div>
							<div class="bottom">п</div>
						</div>
						<div class="rsb">
							<div class="group-location"><span class="group-marker" group-num="Б" group-denum="А">Б</span> <span>314-3</span></div>
							<div class="couple_name">ИГС</div>
							<div class="teacher">Монахова</div>
						</div>
					</div>
				</td>
				<td class="fri"></td>
			</tr>
			<tr>
				<td class="timeout" colspan="6">15:30 - 15:50  ПЕРЕМЕНА</td>
			</tr>
			<tr class="fifth">
				<td class="dtime"><span class="time">15:50 - 17:20</span></td>
				<td class="mon"></td>
				<td class="tue"></td>
				<td class="wed"></td>
				<td class="thu"></td>
				<td class="fri"></td>
			</tr>
			<tr>
				<td class="timeout" colspan="6">17:20 - 17:40  ПЕРЕМЕНА</td>
			</tr>
			<tr class="sixth">
				<td class="dtime"><span class="time">17:40 - 19:10</span></td>
				<td class="mon"></td>
				<td class="tue"></td>
				<td class="wed"></td>
				<td class="thu"></td>
				<td class="fri"></td>
			</tr>
		</table>
	</main>
	<footer>
		<a href="//elerance.com" class="copyright" title="© Elerance Studio, Максим Савин"><span><img src="img/elerance_wt.svg" width="26" height="26" alt="Elerance logo"></span></a>
		<div class="colorbubble red" data-shift-selector=":not(.red)" data-selector=".purple"><span>А</span> Группа <b>А</b></div>
		<div class="colorbubble purple" data-shift-selector=":not(.purple)" data-selector=".red"><span>Б</span> Группа <b>Б</b></div>
		<div class="colorbubble blue" data-selector=":not(.blue)"><span></span> Сейчас</div>
		<div class="colorbubble num_s" data-shift-selector=".denum" data-selector=":not(.num)"><span>ч</span> Числитель</div>
		<div class="colorbubble denum_s" data-shift-selector=".num" data-selector=":not(.denum)"><span>з</span> Знаменатель</div>
		<div class="colorbubble" data-selector=":not(.lab)"><span></span> Лабораторные</div>
		<div class="colorbubble" data-selector=":not(.lection)"><span></span> Лекции</div>
	</footer>
	<script src="engine/js.php?p=jquery-3.3.1,perfectscrollbar,date.format,schedule"></script>
	<script type="text/javascript" >!function(e,t,a){(t[a]=t[a]||[]).push(function(){try{t.yaCounter45535101=new Ya.Metrika({id:45535101,clickmap:!0,trackLinks:!0,accurateTrackBounce:!0,webvisor:!0})}catch(e){}});var c=e.getElementsByTagName("script")[0],n=e.createElement("script"),r=function(){c.parentNode.insertBefore(n,c)};n.type="text/javascript",n.async=!0,n.src="https://mc.yandex.ru/metrika/watch.js","[object Opera]"==t.opera?e.addEventListener("DOMContentLoaded",r,!1):r()}(document,window,"yandex_metrika_callbacks");</script>
	<noscript><div><img src="https://mc.yandex.ru/watch/45535101" style="position:absolute; left:-9999px;" alt=""/></div></noscript>
	<!--Эта страница находится под охраной святой статьи 146 УК РФ-->
</body>
</html>