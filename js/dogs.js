// 犬の入力欄を増やす・減らす
const dogs = document.querySelector('#dogs');
const template = document.querySelector('#dog-template');
const addButton = document.querySelector('#add-dog');
const max = Number(dogs.dataset.max);

// 次に追加する犬の番号（消しても使い回さないので、番号が重ならない）
let nextNo = dogs.children.length;

// 「愛犬 1」「愛犬 2」の番号と、ボタンの表示を整える
function update() {
    const list = dogs.querySelectorAll('.dog');
    list.forEach((dog, i) => {
        dog.querySelector('.dog-number').textContent = i + 1;
        // 1頭だけのときは消せないようにする
        dog.querySelector('.remove-dog').hidden = list.length === 1;
    });
    addButton.hidden = list.length >= max;
}

addButton.addEventListener('click', () => {
    dogs.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__NO__', nextNo));
    nextNo++;
    update();
    dogs.lastElementChild.querySelector('input').focus();
});

dogs.addEventListener('click', (e) => {
    if (e.target.classList.contains('remove-dog')) {
        e.target.closest('.dog').remove();
        update();
    }
});

update();
