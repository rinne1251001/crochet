@extends('layouts.app')

@section('title', '編み図作成中')

@section('content')

	<div id="toolbar" class="toolbar">
		<button id="revoleBtn" class="makingBtn">revolve</button>
		<button id="circleBtn" class="makingBtn">circle</button>
		<button class="makingBtn">straight</button>
		<button id="removeBtn" class="makingBtn">remove</button>
		<button class="makingBtn">move</button>
		<button id="resetBtn" class="makingBtn">reset</button>
		<button class="makingBtn">auto</button>
		<button class="makingBtn">row</button>
		<button id="colorBtn" class="makingBtn">color</button>
        <button id="canvasBtn" class="makingBtn">canvas</button>
		<span id="message" class="makingMsg"></span>
	</div>

	<div id="canvas" class="canvas">
        <div id="makingbox" class="makingbox"></div>
    </div>

	<div id="series" class="series">
		<img id="start" class="symbol" src="images/start.png" alt="わ">
		<img id="single" class="symbol" src="images/single.png" alt="細編み">
		<img id="incsingle" class="symbol" src="images/incsingle.png" alt="細編み２目編入れ">
	</div>

	<div class="save-container">
        <form id="saveForm" action="{{ route('patterns.createFromMaking') }}" method="POST">
			@csrf
			<input type="hidden" name="data" id="dataInput">
		    <button class="saveBtn" type="submit">保存</button>
        </form>
        <form action="{{ route('patterns.create') }}" method="GET">
		    <button class="saveBtn" type="submit">一時保存</button>
        </form>
	</div>


	<script>
		window.addEventListener('DOMContentLoaded', () => {
			const symbols = document.querySelectorAll('.symbol');
			const makingbox = document.getElementById('makingbox');

			//画像をマウスで掴んだ時にdragstartで「画像のURL」を渡す
			for (let i = 0; i < symbols.length; i++) {
				const symbol = symbols[i];										//symbolsの中の画像を1つずつ取り出してsymbolに入れることですべての画像に同じ処理を設定できる
				symbol.addEventListener('dragstart', (event) => {
					event.dataTransfer.setData('text/plain', event.target.id);	//event.target.id を渡してどの画像を掴んだかを特定できるようにする
					event.dataTransfer.effectAllowed = 'copy';					//コピー操作と移動操作を許可
				});
			}
			
			makingbox.addEventListener('dragover', (event) => {
				event.preventDefault();								//ドロップを許可
			});
			
			//ドロップ時の処理
			makingbox.addEventListener('drop', (event) => {
				event.preventDefault();									//ドロップを許可
				const data = event.dataTransfer.getData('text/plain');	//dataにドラッグした画像要素のidを入れる
				const droppedElement = document.getElementById(data);	//droppedElementをドラッグした画像要素として定義する
				let newElement;
				
				//seriesからコピーする時
				if (droppedElement.classList.contains('symbol') && droppedElement.closest("#series")) {
					newElement = document.createElement("img");		//画像作成
					newElement.src = droppedElement.src;
					newElement.width = droppedElement.width;
					newElement.height = droppedElement.height;
					newElement.style.position = 'absolute';
					newElement.id = 'copy-' + Date.now();
					newElement.setAttribute('draggable', 'true');
					newElement.classList.add("symbol");
				//makingbox内にある時
				} else {
					newElement = droppedElement;
				}
				
				const rect = makingbox.getBoundingClientRect();						//getBoundingClientRect()で要素の位置と大きさを取得しmakingboxがページのどの位置にあるのかを知る
				const offsetX = event.clientX - rect.left - newElement.width / 2;	//マウスの位置(x座標)-makingboxの相対座標(x座標)-symbolの画像の幅半分(画像の中心がマウス位置に来るようにするため)＝makingbox内での画像のx座標の配置を決める
				const offsetY = event.clientY - rect.top - newElement.height / 2;	//マウスの位置(y座標)-makingboxの相対座標(y座標)-symbolの画像の高さ半分＝makingbox内での画像のy座標の配置を決める

				newElement.style.position = 'absolute';
				newElement.style.left = offsetX + 'px';	//左端からの位置を指定
				newElement.style.top = offsetY + 'px';	//上からの位置を指定

				makingbox.appendChild(newElement);		//makingboxにコピーした画像を入れる
				
				newElement.addEventListener('dragstart', (event) => {
					event.dataTransfer.setData('text/plain', event.target.id);
					event.dataTransfer.effectAllowed = 'move';
				});
			});

			const symbolss = document.querySelectorAll('.symbol');


			//共通
			const toolbar = document.getElementById("toolbar");			//ボタン群のdivを取得
			const message = document.getElementById("message");			//説明を表示するpタグを取得
			const series = document.getElementById("series");			//編み図記号のあるdivを取得
			
			
			//回転
			const revoleBtn = document.getElementById('revoleBtn');

			
			
			//同心円状
			const circleBtn = document.getElementById("circleBtn");	//同心円状にするボタンのidを取得

			let finishBtn = null;	//完了ボタン
			let mode = null;		//中心を選んだらcenterからitemsに変わる
			let centerEl = null;	//中心にしたい記号
			let selectedItems = [];	//同心円状にしたい記号を格納する配列

			circleBtn.addEventListener("click", () => {	//「同心円状にする」ボタンが押されたら
				mode = "center";						//modeをcenterの状態にする
				centerEl = null;						//centerElを初期化
				selectedItems = [];

				hiddendisplay();
				message.innerHTML = "中心となる記号を選択してね";


				finishBtn.addEventListener("click", () => {		//完了ボタンを押した時
					if (!centerEl || selectedItems.length === 0) {	//中心記号を選んでないか配列に何もないなら
						alert("中心とアイテムを選んでね！");		//ダイアログボックスで注意する
						return;										//returnで選び直す
					}

					const rect = makingbox.getBoundingClientRect();	//makingboxが画面上のどこにあるかをgetBoundingClientRect()で取得
					const boxX = rect.left;							//makingboxが左からどの位置にあるか
					const boxY = rect.top;							//makingboxが上からどの位置にあるか

					const centerRect = centerEl.getBoundingClientRect();			//中心記号が画面上のどこにあるか
					const centerX = centerRect.left - boxX + centerEl.width / 2;	//中心記号が左からどこにあるか
					const centerY = centerRect.top - boxY + centerEl.height / 2;	//中心記号が上からどこにあるか
					
					const radius = 90 + Math.floor(Math.max(0, selectedItems.length - 9) / 3) * 30;		//半径は30pxずつ増える
				
					for (let index = 0; index < selectedItems.length; index++) {		//選択した円にしたい記号がなくなるまでの間繰り返す
						const el = selectedItems[index];								//引数に円にしたい記号を一つずつ代入
						const angle = (index / selectedItems.length) * Math.PI * 2;		//indexが進むごとに円の角度を等分（円を分割した位置×360°）
						const x = centerX + radius * Math.cos(angle) - el.width / 2;	//中心記号の左端からの位置+半径×等分した時の角度のコサイン(横方向の座標)-要素の中央⇒円周上のx座標の位置
						const y = centerY + radius * Math.sin(angle) - el.height / 2;	//中心記号の上端からの位置+半径×等分した時の角度のサイン(縦方向の座標)-要素の中央⇒円周上のy座標の位置
						el.style.position = "absolute";		//absoluteを指定しないと自由に配置できない
						el.style.left = x + "px";			//円にしたい記号のx座標
						el.style.top = y + "px";			//円にしたい記号のy座標
						el.style.outline = "none";			//赤枠を消す
					}

					redisplay();
					centerEl.style.outline = "none";
					mode = null;

				});
			});
			
			makingbox.addEventListener("click", (e) => {					//makingbox内でclickがあった時
				if (!e.target.classList.contains("symbol")) return;			//symbolクラスじゃないなら処理終了
				if (mode === "center") {									//modeがcenterの時
					centerEl = e.target;									//選択した記号を中心記号にする
					message.innerHTML = "同心円状にしたいアイテムを頂点の記号から時計周りに選択し完了を押してね<br>　２回クリックで選択が外れるよ";
					mode = "items";
					e.target.style.outline = "2px solid yellow";
				} else if ( mode === "items") {
					if (e.target !== centerEl) {
						const index = selectedItems.indexOf(e.target);
						if (index === -1) {													//選択した記号がまだ選ばれていないなら
							selectedItems.push(e.target);									//配列selectedItemsに追加
							e.target.style.outline = "2px solid red";						//赤枠つける
						} else {
							selectedItems.splice(index, 1);
							e.target.style.outline = "none";
						}
					}
				}
			});


			//削除ボタン
			const removeBtn = document.getElementById('removeBtn');
			removeBtn.addEventListener("click", () => {
				hiddendisplay();
                message.innerHTML = "削除したい記号を選択してね";
                const removeclick = (e) => {
                    const index = selectedItems.indexOf(e.target);
                    if (index === -1) {
                        selectedItems.push(e.target);
                        e.target.style.outline = "2px solid red";
                    } else {
                        selectedItems.splice(index, 1);
                        e.target.style.outline = "none";
                    }
				};
				makingbox.addEventListener("click", removeclick);
                finishBtn.addEventListener('click', () => {
                    for (let index = 0; index < selectedItems.length; index++) {
                        const el = selectedItems[index];
                        el.style.outline = "none";
                        el.remove();
				    }
					makingbox.removeEventListener("click", removeclick);
				    redisplay();
                })
			})


			//リセットボタン
			const resetBtn = document.getElementById('resetBtn');
			resetBtn.addEventListener('click', () => {
				const copies = makingbox.querySelectorAll('img.symbol');
				for (let i = 0; i < copies.length; i++) {
					copies[i].remove();
				}
			})


			//色変
			const colorBtn = document.getElementById('colorBtn');
			colorBtn.addEventListener('click', () => {
				hiddendisplay();
				const pinkBtn = document.createElement('button');
				pinkBtn.textContent = "ピンク";
				pinkBtn.classList.add("makingBtn");
				toolbar.appendChild(pinkBtn);
				const brownBtn = document.createElement('button');
				brownBtn.textContent = "茶色";
				brownBtn.classList.add("makingBtn");
				toolbar.appendChild(brownBtn);

				const pinkclick = (e) => {
					if (!e.target.classList.contains('symbol')) return;
					e.target.style.filter = "brightness(0) saturate(100%) invert(75%) sepia(4%) saturate(3334%) hue-rotate(314deg) brightness(106%) contrast(92%)";
				};
				const brownclick = (e) => {
					if (!e.target.classList.contains('symbol')) return;
					e.target.style.filter = "brightness(0) saturate(100%) invert(58%) sepia(14%) saturate(855%) hue-rotate(334deg) brightness(84%) contrast(98%)";
				};

				pinkBtn.addEventListener('click', () => {
					makingbox.addEventListener("click", pinkclick);
				});
				brownBtn.addEventListener('click', () => {
					makingbox.addEventListener("click", brownclick);
				});

				finishBtn.addEventListener('click', () => {
                    makingbox.removeEventListener('click', pinkclick);
                    makingbox.removeEventListener('click', brownclick);
					pinkBtn.remove();
    				brownBtn.remove();
                    redisplay();
                });
			})


            //canvas移動
            const canvas = document.getElementById('canvas');
            const canvasBtn = document.getElementById('canvasBtn');
            canvasBtn.addEventListener('click', () => {
                let isDragging = false;
                let lastX, lastY;
                let offsetX = 0;
                let offsetY = 0;

                hiddendisplay();
                message.innerHTML = "クリックで移動させてね";

                function updateTransform() {
                    makingbox.style.transform = `translate(${offsetX}px, ${offsetY}px)`;
                }
                updateTransform();

                const startclick = (e) => {
                    isDragging = true;
                    lastX = e.clientX;
                    lastY = e.clientY;
                };

                const endclick = (e) => {
                    isDragging = false;
                };

                const movingclick = (e) => {
                    if (!isDragging) return;
                    offsetX += e.clientX - lastX;
                    offsetY += e.clientY - lastY;
                    lastX = e.clientX;
                    lastY = e.clientY;
                    updateTransform();
                };

				makingbox.addEventListener('mousedown', startclick);
				makingbox.addEventListener('mouseup', endclick);
				makingbox.addEventListener('mousemove', movingclick);

                finishBtn.addEventListener('click', () => {
                    makingbox.removeEventListener('mousedown', startclick);
                    makingbox.removeEventListener('mouseup', endclick);
                    makingbox.removeEventListener('mousemove', movingclick);
                    redisplay();
                })
            })


			//共通で使う関数
			//隠す関数
			function hiddendisplay() {
				for (let i = 0; i < toolbar.querySelectorAll("button").length; i++) {
					toolbar.querySelectorAll("button")[i].style.display = "none";
				}
				for (let i = 0; i < series.querySelectorAll("img").length; i++) {
					series.querySelectorAll("img")[i].style.display = "none";
				}
				for (let i = 0; i < document.querySelectorAll('.saveBtn').length; i++) {
					document.querySelectorAll('.saveBtn')[i].style.display = "none";
				}
				document.getElementById('series').style.background = "transparent";
                finishBtn = document.createElement("button");
				finishBtn.textContent = "完了";
				finishBtn.id = "finish-btn";
				series.appendChild(finishBtn);
                return finishBtn; //外へ返す
			}

			//再表示関数
			function redisplay() {
				message.innerHTML = "";
				[...toolbar.querySelectorAll("button")].forEach(btn => btn.style.display = "inline-block");
				[...series.querySelectorAll("img")].forEach(img => img.style.display = "inline-block");
				[...document.querySelectorAll('.saveBtn')].forEach(btn => btn.style.display = "inline-block");
                finishBtn.remove();
			}


			//保存
			const saveForm = document.getElementById('saveForm');
			saveForm.addEventListener('submit', () => {
				const symbolsInBox = makingbox.querySelectorAll('img.symbol');
				const data = Array.from(symbolsInBox).map(el => ({
					id: el.id,
					src: el.src,
					x: parseFloat(el.style.left),
					y: parseFloat(el.style.top),
					width: el.width,
					height: el.height,
					filter: el.style.filter || null
				}));
				document.getElementById('dataInput').value = JSON.stringify(data);
			});
		});
		
			
	</script>

@endsection