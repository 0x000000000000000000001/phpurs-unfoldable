<?php
declare(strict_types=1);

namespace Data\Unfoldable;

function unfoldrArrayImpl(
    callable $isNothing,
    callable $fromJust,
    callable $fst,
    callable $snd,
    callable $f,
    mixed $b,
): array {
    $result = [];
    $value = $b;
    if (
        \class_exists(\Data\Maybe\Data_Maybe_Just::class, false) &&
        \class_exists(\Data\Tuple\Data_Tuple_Tuple::class, false)
    ) {
        while (true) {
            $maybe = $f($value);
            if ($maybe instanceof \Data\Maybe\Data_Maybe_Just) {
                $tuple = $maybe->value0;
            } elseif ($maybe instanceof \Data\Maybe\Data_Maybe_Nothing) {
                return $result;
            } else {
                if ($isNothing($maybe)) {
                    return $result;
                }
                $tuple = $fromJust($maybe);
            }
            if ($tuple instanceof \Data\Tuple\Data_Tuple_Tuple) {
                $result[] = $tuple->value0;
                $value = $tuple->value1;
            } else {
                $result[] = $fst($tuple);
                $value = $snd($tuple);
            }
        }
    }
    while (true) {
        $maybe = $f($value);
        if ($isNothing($maybe)) {
            return $result;
        }
        $tuple = $fromJust($maybe);
        $result[] = $fst($tuple);
        $value = $snd($tuple);
    }
}
