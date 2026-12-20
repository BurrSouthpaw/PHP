
<?php

echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n";

$byeCount = 0;

while (true) {
    $phrase = trim(fgets(STDIN));

    // Проверяем, кричит ли внук
    if (str_ends_with($phrase, '!')) {

        // Проверяем, прощается ли он
        if ($phrase === 'ПОКА!') {
            $byeCount++;

            if ($byeCount === 3) {
                echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
                break;
            }
        } else {
            $byeCount = 0;
        }

        // Бабушка отвечает случайным годом
        $year = rand(1930, 1950);
        echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";

    } else {
        $byeCount = 0;
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}
