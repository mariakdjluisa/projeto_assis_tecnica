/* MÁSCARA DE DINHEIRO (padrão brasileiro: 1.234,56)
   Vale para todo campo com class="moeda" (valor base, valor orçado, valor final).
   Conforme a pessoa digita, só os números são aproveitados e os 2 últimos viram os centavos:
   digitar 1 2 3 4 5 6  ->  1,23  ->  12,34  ->  123,45  ->  1.234,56
   O controller depois converte "1.234,56" para 1234.56, que é o formato que o banco guarda. */

// FORMATA UM CAMPO: transforma o que estiver escrito no formato 1.234,56
function formatarMoeda(campo) {
    // Tira tudo que não é número e os zeros à esquerda
    let numeros = campo.value.replace(/\D/g, '').replace(/^0+/, '');

    // Campo apagado: deixa vazio (os valores podem ser opcionais)
    if (numeros === '') {
        campo.value = '';
        return;
    }

    // Garante pelo menos 3 dígitos (ex.: "5" vira "005" -> 0,05)
    numeros = numeros.padStart(3, '0');

    const centavos = numeros.slice(-2);
    // Parte inteira com ponto a cada 3 números (milhar)
    const inteiro = numeros.slice(0, -2).replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    campo.value = inteiro + ',' + centavos;
}

// ENQUANTO DIGITA: "input" dispara a cada tecla digitada (ou ao colar um valor).
// O ouvinte fica no document inteiro, então funciona em qualquer tela que tenha um campo .moeda
document.addEventListener('input', function (evento) {
    const campo = evento.target;
    if (campo.classList && campo.classList.contains('moeda')) {
        formatarMoeda(campo);
    }
});

// AO ABRIR A TELA: formata os campos que já vêm preenchidos
// (ex.: quando o formulário volta com erro e o valor reaparece como 2500.90).
// DOMContentLoaded = página carregou | livewire:navigated = trocou de tela pelo menu lateral (wire:navigate)
function formatarTodos() {
    document.querySelectorAll('input.moeda').forEach(formatarMoeda);
}
document.addEventListener('DOMContentLoaded', formatarTodos);
document.addEventListener('livewire:navigated', formatarTodos);
