<?php

$unfoldr1ArrayImpl = function ($isNothing, $fromJust, $fst, $snd, $f, $b) {
    $result = [];
    $value = $b;
    if (
        \class_exists(\Data\Maybe\Data_Maybe_Just::class, false) &&
        \class_exists(\Data\Tuple\Data_Tuple_Tuple::class, false)
    ) {
        while (true) {
            $tuple = $f($value);
            if ($tuple instanceof \Data\Tuple\Data_Tuple_Tuple) {
                $result[] = $tuple->value0;
                $maybe = $tuple->value1;
            } else {
                $result[] = $fst($tuple);
                $maybe = $snd($tuple);
            }
            if ($maybe instanceof \Data\Maybe\Data_Maybe_Just) {
                $value = $maybe->value0;
            } elseif ($maybe instanceof \Data\Maybe\Data_Maybe_Nothing) {
                return $result;
            } else {
                if ($isNothing($maybe)) {
                    return $result;
                }
                $value = $fromJust($maybe);
            }
        }
    }
    while (true) {
        $tuple = $f($value);
        $result[] = $fst($tuple);
        $maybe = $snd($tuple);
        if ($isNothing($maybe)) {
            return $result;
        }
        $value = $fromJust($maybe);
    }
};

$exports['unfoldr1ArrayImpl'] = $unfoldr1ArrayImpl;
return $exports;
