<?php
function getGambarUtamaKambing(): array {
    return [
        "hero" => "https://images.unsplash.com/photo-1524024973431-2ad916746881?auto=format&fit=crop&w=1200&q=80",
        "pemeriksaan" => "https://images.unsplash.com/photo-1560807707-8cc77767d783?auto=format&fit=crop&w=1000&q=80",
        "fallback" => "https://images.unsplash.com/photo-1524024973431-2ad916746881?auto=format&fit=crop&w=900&q=80"
    ];
}

function getGambarPenyakit(string $kodePenyakit): string {
    $fallback = getGambarUtamaKambing()["fallback"];

    $peta = [
        "P1"  => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQrgQjdtnlQ8wK6wLYqQy1e0ibN_7CFLPEWj_UajJ2mWzpBSVSXrR1TZYnK&s=10",
        "P2"  => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRvIdX0gRWthDSH0qIUABd_0uAIN8PavbTDmMSNlRkPW4iW6ap2CSincZnV&s=10",
        "P3"  => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSsPVadpCaBuU5Q0KreQS_e4xfcFwF3fGAs71ep_1eepjy4RF8TKfDaOTLw&s=10",
        "P4"  => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ6ynjzvukzmQRSGpAzP-vrIG6m1_Ul6sutU4zoMJ7g2OQFcXvhPgFQAHA2&s=10",
        "P5"  => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ1W-ZEBMH4bgepbeDNYLUtPdalJ12HXSt4s-KU0WgP13Lr_zUAx7xym5s&s=10",
        "P6"  => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRbVkFaQwV0Xjm0B4mPcV1m8d9Xlw3as2D-wrlUDLjmiBY_ONdnY8WJSH8&s=10",
        "P7"  => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTejggxI7pyepBrz4Vs_-g6ayINVK8yaijhMilY8YSYnvtToTQIG45kjrcx&s=10",
        "P8"  => "https://u.osu.edu/sheep/files/2021/04/pinkeye_Susan-S.png",
        "P9"  => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRVi7v_DzEs20aa3RzIknYFRw3boac5CN-iWl7ILEhkOpDhBjdGAnaaPk0&s=10",
        "P10" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRSflg1bblrs6czRHGWpMtp2RZyEW0O2Rc5HirDU_525uWOdb_39jqjzKM&s=10",
        "P11" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTGBjErAHcQllEM46woYNgBiJnM0oZYSkyV_swRlflbej8nwvCJXsWqwIA&s=10",
        "P12" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTpdvWTWicwGlmbKX5nL5RgQKkvlpkqCbjvn4lKV2egs43bQVQzW0WXYIU&s=10",
        "P13" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSvrokCrN-x7d2NLoGwO07iSC0xbu1ZWeILtgfiwXAYeLFTtRiM59CjhIta&s=10",
        "P14" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQkTD5HY2KtHtGGSIN1azIGl3wVmBSh4KYpBEORyCGD4nz8D7WlHs_Zqd8&s=10",
    ];

    $key = strtoupper(trim($kodePenyakit));
    return $peta[$key] ?? $fallback;
}
?>