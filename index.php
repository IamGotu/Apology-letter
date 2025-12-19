<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Apology Letter</title>
  <style>
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #fde2e4, #fadadd);
      font-family: "Palatino Linotype", "Book Antiqua", Palatino, serif;
    }

    /* Envelope */
    .envelope {
      position: relative;
      width: 420px;
      height: 260px;
      cursor: pointer;
      perspective: 1000px;
    }

    .envelope-base {
      position: absolute;
      width: 100%;
      height: 100%;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      z-index: 1;
    }

    .envelope-flap {
      position: absolute;
      width: 100%;
      height: 100%;
      background: #f4b6c2;
      clip-path: polygon(0 0, 100% 0, 50% 55%);
      transform-origin: top;
      transition: transform 1s ease;
      z-index: 3;
    }

    .heart {
      position: absolute;
      bottom: 18px;
      left: 50%;
      transform: translateX(-50%);
      font-size: 28px;
      color: #e63946;
      z-index: 4;
    }

    /* Letter */
    .letter {
      position: absolute;
      top: 20px;
      left: 10px;
      width: 400px;
      height: 420px;
      background: #fffafc;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      padding: 28px 20px;
      box-sizing: border-box;
      transform: translateY(280px);
      transition: transform 1.2s ease, opacity 0.6s ease;
      z-index: -1;
      opacity: 0;
      overflow-y: auto;
    }

    .letter h2 {
      text-align: center;
      margin-top: 0;
      color: #c1121f;
    }

    .letter p {
      line-height: 1.8;
      color: #3a2a2a;
      text-align: justify;
    }

    .signature {
      margin-top: 40px;
      font-style: italic;
    }

    /* Open state */
    .envelope.open .envelope-flap {
      transform: rotateX(-180deg);
      z-index: 0;
    }

    .envelope.open .letter {
      transform: translateY(-40px);
      opacity: 1;
      z-index: 5;
    }

    /* Hint text */
    .hint {
      position: absolute;
      top: -40px;
      width: 100%;
      text-align: center;
      font-size: 14px;
      color: #6b4f4f;
      font-style: italic;
    }
  </style>
</head>
<body>

  <div class="envelope" onclick="this.classList.toggle('open')">
    <div class="hint">Tap or click to open ❤</div>

    <div class="envelope-base"></div>
    <div class="envelope-flap"></div>
    <div class="heart">❤</div>

    <div class="letter">
      <h2>Abuu</h2>

      <p>
        Good day po Abuu. I am writing this letter with an honest heart and genuine remorse. Sorry
        po kung natulugan tika gabie po. I don't blame you for being upset.
        Kabalo ko gi kapoy sad ka tungod sa kadaghan sa imong gi trabaho. 
      </p>

      <p>
        This letter is not meant to rush forgiveness. I only hope to show, over
        time and through consistency, that I am learning and that my love for
        you is sincere. I love you so much Abuu and I miss you so much everyday.
      </p>

      <p class="signature">
        With all my heart,<br />
        Abuu
      </p>
    </div>
  </div>

</body>
</html>