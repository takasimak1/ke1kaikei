<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8" />
  <title>Pokus 重ね数字デモ</title>
  <link rel="stylesheet" href="pokus.css">
    body {
      font-family: sans-serif;
      background: #f5f5f5;
      text-align: center;
      padding: 2em;
    }
    input {
      font-size: 1.5em;
      padding: 0.5em;
      width: 220px;
    }
    button {
      font-size: 1.2em;
      padding: 0.5em 1em;
      margin-left: 0.5em;
    }
    .output {
      margin-top: 2em;
      font-size: 72px;
      padding: 1em;
      background: #fff;
      border: 2px dashed #aaa;
    }
    @font-face {
      font-family: 'Pokus';
      src: url('PokusMA.woff2') format('woff2');
    }
    .pokus {
      font-family: 'Pokus', sans-serif;
      color: purple;
    }
  </style>
</head>
<body>
  <h1>✨ Pokus 重ね数字生成 ✨</h1>
  <p>例：「1980」→ Pokus グリフで重ね表示<br />
  コピーしてイラストレータ等に貼り付けてご利用ください<br />
  ポックスフォントをお持ちの方のみへのサービスです</p>

  <input type="text" id="input" placeholder="例: 1980">
  <button onclick="convert()">変換</button>

  <div class="output pokus" id="output"></div>

  <script>
    const linDim = [
      ["", "", "", "", "", "", "", "", "", "", "", ""],
      ["", "", "", "", "", "", "", "", "", "", "", ""],
      ["", "", "", "", "", "", "", "", "", "", "", ""],
      ["", "", "", "", "", "", "", "", "", "", "", ""],
      ["", "", "", "", "", "", "", "", "", "", "", ""],
      ["", "", "", "", "", "", "", "", "", "", "", ""],
      ["", "", "", "", "", "", "", "", "", "", "", ""],
      ["", "", "", "", "", "", "", "", "", "", "", ""],
      ["", "", "", "", "", "", "", "", "", "", "", ""],
      ["", "", "", "", "", "", "", "", "", "", "", ""],
      ["", "", "", "", "", "", "", "", "", "", "", ""],
      ["", "", "", "", "", "", "", "", "", "", ",", ""]
    ];

    function convert() {
      let input = document.getElementById("input").value;
      input = input.replace(/[^\d]/g, ""); // 数字以外除去
      if (!input) return;

      const yenIndex = 11;
      const glyphs = [];
      glyphs.push(linDim[0][yenIndex]);

      let oldNum = null;

      let reversed = input.split("").reverse();

      for (let i = 0; i < reversed.length;) {
        if ((i + 1) % 4 === 0) {
          const comma = linDim[oldNum][10];
          glyphs.push(comma);
          oldNum = 10;
        }

        let current = parseInt(reversed[i]);
        let row = (oldNum == null) ? 11 : oldNum;
        let col = (current === 0) ? 9 : current - 1;
        let glyph = linDim[row][col];

        glyphs.push(glyph);
        oldNum = col;
        i++;
      }

      const result = glyphs.reverse().join("");
      document.getElementById("output").textContent = result;
    }
  </script>
</body>
</html>