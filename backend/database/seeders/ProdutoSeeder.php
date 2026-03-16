<?php

namespace Database\Seeders;

use App\Models\Produto;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    public function run(): void
    {
        $produtos = [
            ['nome' => 'Notebook Dell Inspiron', 'preco' => 3499.90, 'descricao' => 'Notebook 15.6 polegadas, 16GB RAM, SSD 512GB'],
            ['nome' => 'Cadeira Gamer ThunderX3', 'preco' => 899.00, 'descricao' => 'Cadeira ergonomica com apoio lombar'],
            ['nome' => 'Teclado Mecanico Redragon', 'preco' => 299.90, 'descricao' => 'Switch blue, RGB, layout ABNT2'],
            ['nome' => 'Monitor LG 27 4K', 'preco' => 2199.00, 'descricao' => 'Monitor IPS 27 polegadas UHD'],
            ['nome' => 'Mouse Logitech MX Master', 'preco' => 499.90, 'descricao' => 'Mouse sem fio ergonomico'],
            ['nome' => 'Headset HyperX Cloud II', 'preco' => 349.90, 'descricao' => 'Headset 7.1 surround'],
            ['nome' => 'Webcam Logitech C920', 'preco' => 279.90, 'descricao' => 'Full HD 1080p com microfone'],
            ['nome' => 'SSD Samsung 1TB', 'preco' => 459.00, 'descricao' => 'SSD NVMe M.2 leitura 3500MB/s'],
            ['nome' => 'Mousepad Gamer XL', 'preco' => 79.90, 'descricao' => 'Mousepad estendido 90x40cm'],
            ['nome' => 'Hub USB-C 7 em 1', 'preco' => 189.90, 'descricao' => 'HDMI, USB 3.0, SD, ethernet'],
            ['nome' => 'Caixa de Som JBL Flip', 'preco' => 599.00, 'descricao' => 'Bluetooth, a prova dagua'],
            ['nome' => 'Suporte Monitor Articulado', 'preco' => 159.90, 'descricao' => 'Suporte de mesa para monitores ate 32 pol'],
            ['nome' => 'Fonte 650W Corsair', 'preco' => 429.00, 'descricao' => '80 Plus Bronze, modular'],
            ['nome' => 'Memoria RAM 16GB DDR5', 'preco' => 389.90, 'descricao' => 'DDR5 4800MHz CL40'],
            ['nome' => 'Gabinete Gamer NZXT', 'preco' => 549.00, 'descricao' => 'Mid Tower com painel de vidro'],
            ['nome' => 'Placa de Video RTX 4060', 'preco' => 2299.00, 'descricao' => '8GB GDDR6 DLSS 3'],
            ['nome' => 'Processador Ryzen 5 7600', 'preco' => 1199.00, 'descricao' => '6 cores 12 threads AM5'],
            ['nome' => 'Cabo HDMI 2.1 2m', 'preco' => 49.90, 'descricao' => 'Suporte 4K 120Hz'],
            ['nome' => 'Cooler para CPU Deepcool', 'preco' => 179.90, 'descricao' => 'Tower cooler com 4 heatpipes'],
            ['nome' => 'Placa Mae B650 Asus', 'preco' => 1099.00, 'descricao' => 'Socket AM5, DDR5, PCIe 4.0'],
            ['nome' => 'Tablet Samsung Galaxy Tab', 'preco' => 1899.00, 'descricao' => 'Tela 10.4, 64GB, Wi-Fi'],
            ['nome' => 'Carregador USB-C 65W', 'preco' => 129.90, 'descricao' => 'GaN, carga rapida PD'],
            ['nome' => 'Pen Drive 128GB', 'preco' => 59.90, 'descricao' => 'USB 3.2 leitura 400MB/s'],
            ['nome' => 'Fone Bluetooth AirPods', 'preco' => 1299.00, 'descricao' => 'Cancelamento de ruido ativo'],
            ['nome' => 'Ring Light 10 polegadas', 'preco' => 89.90, 'descricao' => 'LED com tripe e suporte celular'],
            ['nome' => 'Smart Watch Amazfit', 'preco' => 349.00, 'descricao' => 'GPS, oximetro, 14 dias bateria'],
            ['nome' => 'Impressora HP DeskJet', 'preco' => 399.00, 'descricao' => 'Multifuncional Wi-Fi, jato de tinta'],
            ['nome' => 'Roteador Wi-Fi 6 TP-Link', 'preco' => 299.00, 'descricao' => 'AX1500, dual band'],
            ['nome' => 'Mochila Notebook 15.6', 'preco' => 129.00, 'descricao' => 'Compartimento acolchoado, USB'],
            ['nome' => 'Apoio de Pulso Ergonomico', 'preco' => 39.90, 'descricao' => 'Gel, para teclado'],
            ['nome' => 'Monitor Samsung 24 Full HD', 'preco' => 849.00, 'descricao' => 'IPS 75Hz, HDMI e VGA'],
            ['nome' => 'Teclado Logitech K380', 'preco' => 219.00, 'descricao' => 'Bluetooth, multi-dispositivo'],
            ['nome' => 'Mouse Razer DeathAdder', 'preco' => 199.90, 'descricao' => '20000 DPI, ergonomico'],
            ['nome' => 'Capa Notebook 14 pol', 'preco' => 49.90, 'descricao' => 'Neoprene, resistente a agua'],
            ['nome' => 'Filtro de Linha 6 tomadas', 'preco' => 34.90, 'descricao' => 'Com protetor contra surto'],
            ['nome' => 'Cabo USB-C 2m', 'preco' => 29.90, 'descricao' => 'USB 3.1, carga rapida 60W'],
            ['nome' => 'Suporte Notebook Aluminio', 'preco' => 139.90, 'descricao' => 'Ajustavel, ventilacao'],
            ['nome' => 'HD Externo Seagate 2TB', 'preco' => 429.00, 'descricao' => 'USB 3.0, portatil'],
            ['nome' => 'Microfone HyperX SoloCast', 'preco' => 299.00, 'descricao' => 'USB, condensador, plug and play'],
            ['nome' => 'Controle Xbox Wireless', 'preco' => 399.00, 'descricao' => 'Bluetooth, compativel com PC'],
            ['nome' => 'Notebook Lenovo IdeaPad', 'preco' => 2799.00, 'descricao' => '14 pol, Ryzen 5, 8GB, SSD 256GB'],
            ['nome' => 'Placa de Video RX 7600', 'preco' => 1899.00, 'descricao' => '8GB GDDR6, AMD RDNA 3'],
            ['nome' => 'Kit Teclado e Mouse Sem Fio', 'preco' => 119.90, 'descricao' => 'Logitech MK235, pilhas inclusas'],
            ['nome' => 'Estabilizador 1000VA', 'preco' => 249.00, 'descricao' => 'SMS, 4 tomadas, bivolt'],
            ['nome' => 'Adaptador Wi-Fi USB', 'preco' => 69.90, 'descricao' => 'AC1300, dual band, antena externa'],
            ['nome' => 'Webcam Full HD Trust', 'preco' => 149.90, 'descricao' => '1080p, microfone integrado'],
            ['nome' => 'SSD Kingston 480GB', 'preco' => 229.00, 'descricao' => 'SATA III, leitura 500MB/s'],
            ['nome' => 'Caixa de Som Edifier R1000', 'preco' => 399.00, 'descricao' => '2.0, 24W RMS, madeira'],
            ['nome' => 'Base Cooler Notebook', 'preco' => 89.90, 'descricao' => '2 ventoinhas, LED azul, USB'],
            ['nome' => 'Fone de Ouvido JBL Tune', 'preco' => 159.00, 'descricao' => 'Bluetooth 5.0, 40h bateria'],
        ];

        $users = User::where('is_admin', false)->get();

        $index = 0;
        foreach ($users as $user) {
            $count = rand(1, 5);
            for ($i = 0; $i < $count && $index < count($produtos); $i++) {
                $createdAt = $user->created_at->copy()->addDays(rand(0, 60));
                Produto::create(array_merge($produtos[$index], [
                    'user_id' => $user->id,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt->copy()->addDays(rand(0, 15)),
                ]));
                $index++;
                if ($index >= count($produtos)) {
                    $index = 0;
                }
            }
        }
    }
}
