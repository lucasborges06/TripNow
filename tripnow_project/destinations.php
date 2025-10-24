<?php
// destinations.php - sample destination data
function get_destinations(){
    return [
        [
            "id" => 1,
            "title" => "Lisboa Encantadora",
            "country" => "Portugal",
            "region" => "Europa",
            "duration" => 4,
            "price" => "R$ 4.200 (estimado)",
            "image" => "assets/lisbon.jpg",
            "highlights" => ["Tram 28", "Belém", "Miradouros", "Pastéis de nata"],
            "description" => "Caminhe pelas ruas de paralelepípedos, aproveite miradouros e saboreie a culinária local."
        ],
        [
            "id" => 2,
            "title" => "Aventura em Cusco",
            "country" => "Peru",
            "region" => "América do Sul",
            "duration" => 6,
            "price" => "R$ 3.100 (estimado)",
            "image" => "assets/cusco.jpg",
            "highlights" => ["Machu Picchu", "Vale Sagrado", "Mercados locais"],
            "description" => "Base perfeita para explorar Machu Picchu e vivenciar a cultura andina."
        ],
        [
            "id" => 3,
            "title" => "Praias da Costa Amalfitana",
            "country" => "Itália",
            "region" => "Europa",
            "duration" => 5,
            "price" => "R$ 6.000 (estimado)",
            "image" => "assets/amalfi.jpg",
            "highlights" => ["Positano", "Ravello", "Passeios de barco"],
            "description" => "Cenários dramáticos, vilarejos à beira-mar e gastronomia incrível."
        ]
    ];
}
?>
