@props(['jenis'])
<x-lencana :nilai="$jenis === 'resmi' ? 'resmi' : 'sedang'" :teks="['resmi' => 'Skor resmi', 'internal' => 'Skor internal, bukan skor resmi', 'simulasi' => 'Simulasi'][$jenis]" />
