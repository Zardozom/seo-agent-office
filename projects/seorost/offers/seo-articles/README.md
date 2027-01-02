# КП SEO статьями — интерактивная презентация

Автономный блок коммерческого предложения для seorost.ru. Сайт не изменяется. Публикация на хостинг в этой версии не выполняется.

Файл: `index.html` — один самодостаточный документ. Стили, скрипт, SVG и оригинальный портрет встроены. Внешних зависимостей нет. Стили изолированы внутри `#sr-offer`.

## Вставка через iframe

Разместите `index.html` по постоянному адресу и вставьте код:

```html
<iframe
  id="sr-offer-frame"
  title="Коммерческое предложение: SEO-продвижение статьями"
  src="https://seorost.ru/path/to/offers/seo-articles/index.html"
  style="width:100%;border:0;display:block;min-height:720px;"
  loading="lazy"
></iframe>
<script>
  (function () {
    var frame = document.getElementById("sr-offer-frame");
    window.addEventListener("message", function (event) {
      if (!event.data || event.data.type !== "sr-offer-height") return;
      var height = Number(event.data.height);
      if (height > 0) frame.style.height = height + "px";
    });
  })();
</script>
```

Замените `src` на фактический URL файла. Высота подстраивается сообщением `sr-offer-height`.

## Управление

- Кнопки «Назад» и «Далее», счётчик экранов.
- Стрелки клавиатуры работают, когда блок `#sr-offer` в фокусе.
- Свайп влево и вправо.
- Кнопка «Печать» выводит все 10 экранов.
- Автолистания нет.
- При `prefers-reduced-motion` анимация не проигрывается, сразу виден итоговый кадр.

## Содержание

Тексты, расчёты, стоимость 54 900 ₽, скидка 10 %, цена 49 410 ₽, экономия 5 490 ₽, реквизиты ИП и контакты сохранены по прототипу PPTX. Примеры помечены как расчёт, не как обещание результата.
