<?php require_once __DIR__ . '/../includes/schedule.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>ПРИ-117 - расписание седьмого семестра</title>
	<link rel="icon" href="img/icon.ico">
	<meta property="og:title" content="ПРИ-117 - расписание седьмого семестра">
	<meta property="og:description" content="Интеграктивное расписание седьмого семестра группы ПРИ-117 института ИТиР ВлГУ">
	<meta property="og:image" content="img/ogimg.png">
	<meta property="og:type" content="article">
	<meta property="og:url" content="//dl.mksavin.ru/schedule/seventh/">
</head>
<body class="<?=scheduleThemeClass($_COOKIE['theme'] ?? '')?>">
	<link rel="stylesheet" href="engine/css.php?p=perfectscrollbar">
	<div class="overlay" id="modal_files">
		<span class="close">
			<img src="img/close.png" alt="" width="32" height="32">
			<span>Кликните вне окна чтобы закрыть</span>
		</span>
		<div class="modal right book">
			<div class="page active" data-page-id="1">
				<div class="title">Файлы <a href="#" class="button short ml-2 page-navigator" data-target="2">Сгенерировать шаблон</a></div>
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
							<?php if(!$contents){ ?>
							<img src="<?=escapeHtml($image)?>" class="unhovered" alt="">
							<img src="<?=escapeHtml($image_white)?>" class="hovered" alt="">
							<?php } ?>
							<?php if(!$nosize){ ?>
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
				<?php } ?>
				<?php if(count($files) == 0){ ?>
					Файлов, приложенных к сайту, нет
				<?php } ?>
				</div>
			</div>
			<div class="page" data-page-id="2">
				<div class="title">Генератор шаблонов <a href="#" class="button short ml-2 page-navigator" data-target="1">Файлы</a></div>
				<form class="form js-generator-form">
					<div class="row">
						<div class="col mr-27p">
							<div class="form-group">
								<label for="">Ваше ФИО</label>
								<input type="text" required name="student-name" class="control js-generator-form-name" value="<?=escapeHtml($_COOKIE['studentName'] ?? '')?>">
							</div>
							<div class="form-group js-generator-form-settings-more-toggle-group">
								<label for="">Дисциплина</label>
								<select name="discipline" class="control js-generator-form-discipline-select">
									<option value="">Выберите дисциплину</option>
									<option value="Геометрическое моделирование" data-teacher="Монахова Г.Е" data-teacher-group="">ГМ - Монахова</option>
									<option value="Графический и веб-дизайн" data-teacher="Монахова Г.Е" data-teacher-group="">ГиВД - Монахова</option>
									<option value="Технологии разработки мобильных приложений" data-teacher="Козаев А.Т" data-teacher-group="">ТРаМП - Козаев</option>
									<option value="Информационные технологии в образовании" data-teacher="Ланская М.С" data-teacher-group="">ИТО - Ланская</option>
									<option value="Интегрированные информационные системы" data-teacher="Ланская М.С" data-teacher-group="">ИИС - Ланская</option>
									<option value="Программирование компьютерной графики" data-teacher="Жигалов И.Е." data-teacher-group="">ПКГ - Жигалов</option>
									<option value="Качество программных информационных систем" data-teacher="Хорошева Е.Р." data-teacher-group="">КПИС - Хорошева</option>
								</select>
							</div>
							<div class="form-group js-generator-form-settings-more-toggle-group" style="display:none">
								<label for="">Дисциплина</label>
								<input type="text" name="discipline" class="control js-generator-form-discipline">
							</div>
						</div>
						<div class="col">
							<div class="form-group js-generator-form-settings-more-toggle-group">
								<label for="">Не хватает настроек?</label>
								<div>
									<a href="#" class="button js-generator-form-settings-more-toggle">
										<img src="img/settings.svg" alt="К" height="18">Больше настроек
									</a>
								</div>
							</div>
							<div class="form-group js-generator-form-settings-more-toggle-group" style="display:none">
								<label for="">Много настроек?</label>
								<div>
									<a href="#" class="button js-generator-form-settings-more-toggle">
										<img src="img/settings.svg" alt="К" height="18">Меньше настроек
									</a>
								</div>
							</div>
							<div class="form-group">
								<label for="">Номер работы</label>
								<input type="text" name="work-number" class="control">
							</div>
						</div>
					</div>
					<div class="row js-generator-form-settings-more" style="display:none">
						<div class="col mr-27p">
							<div class="form-group">
								<label for="">Преподаватель</label>
								<input type="text" name="teacher-name" class="control js-generator-form-teacher">
							</div>
							<div class="form-group">
								<label for="">Город</label>
								<input type="text" name="city" class="control" value="Владимир">
							</div>
							<div class="form-group">
								<label for="">Год</label>
								<input type="text" name="year" class="control" value="<?=date('Y')?>">
							</div>
						</div>
						<div class="col">
							<div class="form-group">
								<label for="">Должность</label>
								<input type="text" name="teacher-group" class="control js-generator-form-teacher-position">
							</div>
							<div class="form-group">
								<label for="">Группа</label>
								<input type="text" name="student-group" class="control" value="ПРИ-117">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col mr-27p">
							<div class="form-group">
								<button type="submit" class="button blue" onclick="ym(45535101, 'reachGoal', 'generator_generate', {name: $('.js-generator-form-name').val()}); return true;">Сгенерировать</button>
							</div>
						</div>
					</div>
				</form>
				<div class="generator-success alert alert-success d-none">
					Ваш файл: <a href="#" class="js-link alert-link" download="file.docx">Файл</a>
				</div>
			</div>
		</div>
	</div>
	<header>
		<div class="fl_l">
			<div class="belonging">
				<h2>4 КУРС</h2>
				<b>7 СЕМЕСТР</b>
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
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=879" target="_blank" class="num lection">
						<div class="sb">
							<div>1</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">A/Б <span>314-3</span></div>
							<div class="couple_name" title="Графический и веб-дизайн">ГиВД</div>
							<div class="teacher">Монахова</div>
						</div>
					</a>
				</td>
				<td class="tue"></td>
				<td class="wed splitted">
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=376" target="_blank" class="num lection">
						<div class="sb">
							<div>1</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>213-3</span></div>
							<div class="couple_name" title="Информационные технологии в образовании">ИТО</div>
							<div class="teacher">Озерова</div>
						</div>
					</a>
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=492" target="_blank" class="denum lection">
						<div class="sb">
							<div>1</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>410-2</span></div>
							<div class="couple_name" title="Качество программных информационных систем">КПИС</div>
							<div class="teacher">Хорошева</div>
						</div>
					</a>
				</td>
				<td class="thu"></td>
				<td class="fri splitted">
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=840" target="_blank" class="num lab red">
						<div class="sb">
							<div>1</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name" title="Технологии разработки мобильных приложений">ТРаМП</div>
							<div class="teacher">Козаев</div>
						</div>
					</a>
				</td>
			</tr>
			<tr>
				<td class="timeout" colspan="6">10:00 - 10:20  ПЕРЕМЕНА</td>
			</tr>
			<tr class="second">
				<td class="dtime"><span class="time">10:20 - 11:50</span></td>
				<td class="mon splitted">
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=840" target="_blank" class="num lection">
						<div class="sb">
							<div>2</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">A/Б <span>410-2</span></div>
							<div class="couple_name" title="Технологии разработки мобильных приложений">ТРаМП</div>
							<div class="teacher">Салех</div>
						</div>
					</a>
				</td>
				<td class="tue"></td>
				<td class="wed splitted">
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=685" target="_blank" class="num lection purple">
						<div class="sb">
							<div>2</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>119-3</span></div>
							<div class="couple_name" title="Интегрированные информационные системы">ИИС</div>
							<div class="teacher">Градусов</div>
						</div>
					</a>
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=492" target="_blank" class="denum lection">
						<div class="sb">
							<div>2</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>410-2</span></div>
							<div class="couple_name" title="Качество программных информационных систем">КПИС</div>
							<div class="teacher">Хорошева</div>
						</div>
					</a>
				</td>
				<td class="thu"></td>
				<td class="fri splitted">
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=840" target="_blank" class="num lab red">
						<div class="sb">
							<div>2</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name" title="Технологии разработки мобильных приложений">ТРаМП</div>
							<div class="teacher">Козаев</div>
						</div>
					</a>
				</td>
			</tr>
			<tr>
				<td class="timeout" colspan="6">11:50 - 12:10  ПЕРЕМЕНА</td>
			</tr>
			<tr class="third">
				<td class="dtime"><span class="time">12:10 - 13:40</span></td>
				<td class="mon splitted">
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=840" target="_blank" class="num practice purple">
						<div class="sb">
							<div>3</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>414-2</span></div>
							<div class="couple_name" title="Технологии разработки мобильных приложений">ТРаМП</div>
							<div class="teacher">Салех</div>
						</div>
					</a>
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=376" target="_blank" class="denum lab red">
						<div class="sb">
							<div>3</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>414-2</span></div>
							<div class="couple_name" title="Информационные технологии в образовании">ИТО</div>
							<div class="teacher">Ланская</div>
						</div>
					</a>
				</td>
				<td class="tue"></td>
				<td class="wed splitted">
					<a href="#" class="invisible"></a>
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=685" target="_blank" class="denum practice purple">
						<div class="sb">
							<div>3</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>119-3</span></div>
							<div class="couple_name" title="Интегрированные информационные системы">ИИС</div>
							<div class="teacher">Градусов</div>
						</div>
					</a>
				</td>
				<td class="thu splitted">
					<a href="#" class="invisible"></a>
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=492" target="_blank" class="denum lab red">
						<div class="sb left">
							<div>3</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>418-2</span></div>
							<div class="couple_name" title="Качество программных информационных систем">КПИС</div>
							<div class="teacher">Хорошева</div>
						</div>
					</a>
				</td>
				<td class="fri"></td>
			</tr>
			<tr>
				<td class="timeout" colspan="6">13:40 - 14:00  ПЕРЕМЕНА</td>
			</tr>
			<tr class="fourth">
				<td class="dtime"><span class="time">14:00 - 15:30</span></td>
				<td class="mon splitted">
					<a href="#" class="invisible"></a>
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=685" target="_blank" class="denum lab red">
						<div class="sb">
							<div>4</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>414-2</span></div>
							<div class="couple_name" title="Интегрированные информационные системы">ИИС</div>
							<div class="teacher">Ланская</div>
						</div>
					</a>
				</td>
				<td class="tue"></td>
				<td class="wed"></td>
				<td class="thu">
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=882" target="_blank" class="num denum lection">
						<div class="sb left">
							<div>4</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name" title="Геометрическое моделирование">ГМ</div>
							<div class="teacher">Монахова</div>
						</div>
					</a>
				</td>
				<td class="fri"></td>
			</tr>
			<tr>
				<td class="timeout" colspan="6">15:30 - 15:50  ПЕРЕМЕНА</td>
			</tr>
			<tr class="fifth">
				<td class="dtime"><span class="time">15:50 - 17:20</span></td>
				<td class="mon splitted">
					<a href="#" class="invisible"></a>
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=473" target="_blank" class="denum lection">
						<div class="sb">
							<div>5</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name" title="Программирование компьютерной графики">ПКГ</div>
							<div class="teacher">Жигалов</div>
						</div>
					</a>
				</td>
				<td class="tue splitted">
					<a href="#" class="invisible"></a>
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=473" target="_blank" class="denum lab red">
						<div class="sb">
							<div>5</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name" title="Программирование компьютерной графики">ПКГ</div>
							<div class="teacher">Жигалов</div>
						</div>
					</a>
				</td>
				<td class="wed"></td>
				<td class="thu splitted">
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=882" target="_blank" class="num lab red">
						<div class="sb left">
							<div>5</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name" title="Геометрическое моделирование">ГМ</div>
							<div class="teacher">Монахова</div>
						</div>
					</a>
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=879" target="_blank" class="denum lab red">
						<div class="sb left">
							<div>5</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name" title="Графический и веб-дизайн">ГиВД</div>
							<div class="teacher">Монахова</div>
						</div>
					</a>
				</td>
				<td class="fri"></td>
			</tr>
			<tr>
				<td class="timeout" colspan="6">17:20 - 17:40  ПЕРЕМЕНА</td>
			</tr>
			<tr class="sixth">
				<td class="dtime"><span class="time">17:40 - 19:10</span></td>
				<td class="mon"></td>
				<td class="tue splitted">
					<a href="#" class="invisible"></a>
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=473" target="_blank" class="denum lab red">
						<div class="sb">
							<div>6</div>
							<div class="bottom">з</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name" title="Программирование компьютерной графики">ПКГ</div>
							<div class="teacher">Жигалов</div>
						</div>
					</a>
				</td>
				<td class="wed"></td>
				<td class="thu splitted">
					<a href="//ispi.cdo.vlsu.ru/course/view.php?id=882" target="_blank" class="num lab red">
						<div class="sb left">
							<div>6</div>
							<div class="bottom">ч</div>
						</div>
						<div class="rsb">
							<div class="group-location">А/Б <span>314-3</span></div>
							<div class="couple_name" title="Геометрическое моделирование">ГМ</div>
							<div class="teacher">Монахова</div>
						</div>
					</a>
				</td>
				<td class="fri"></td>
			</tr>
		</table>
	</main>
	<footer>
		<a href="//elerance.com" class="copyright" title="© Elerance Studio, Максим Савин"><span><img src="img/elerance_wt.svg" width="26" height="26" alt="Elerance logo"></span></a>
		<a href="#" class="theme-changer js-theme-changer" title="Сменить тему"><span><img src="img/light_icon_wt.svg" width="26" height="26" alt="Elerance logo"></span></a>
		<?php /*
			<div class="colorbubble red" data-shift-selector=":not(.red)" data-selector=".purple"><span>А</span> Группа <b>А</b></div>
			<div class="colorbubble purple" data-shift-selector=":not(.purple)" data-selector=".red"><span>Б</span> Группа <b>Б</b></div>
		*/?>
		<div class="colorbubble blue" data-selector=":not(.blue)"><span></span> Сейчас</div>
		<div class="colorbubble num_s" data-weektype="num" data-shift-selector=".denum" data-selector=":not(.num)"><span>ч</span> Числитель</div>
		<div class="colorbubble denum_s" data-weektype="denum" data-shift-selector=".num" data-selector=":not(.denum)"><span>з</span> Знаменатель</div>
		<div class="colorbubble red" data-selector=":not(.lab)"><span></span> Лабораторные</div>
		<div class="colorbubble purple" data-selector=":not(.practice)"><span></span> Практики</div>
		<div class="colorbubble" data-selector=":not(.lection)"><span></span> Лекции</div>
	</footer>
	<script src="https://cdn.jsdelivr.net/npm/js-cookie@beta/dist/js.cookie.min.js"></script>
	<script src="engine/js.php?p=jquery-3.3.1,perfectscrollbar,date.format,schedule"></script>
	<script type="text/javascript">(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})(window,document,"script","https://mc.yandex.ru/metrika/tag.js","ym");ym(45535101,"init",{clickmap:!0,trackLinks:!0,accurateTrackBounce:!0,webvisor:!0})</script>
	<noscript><div><img src="https://mc.yandex.ru/watch/45535101" style="position:absolute; left:-9999px;" alt=""/></div></noscript>
	<!--Эта страница находится под охраной святой статьи 146 УК РФ-->
</body>
</html>
