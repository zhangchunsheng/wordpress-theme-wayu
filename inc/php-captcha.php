<?php
/**
 * @link https://github.com/lifei6671/php-captcha
 * @author lifei6671
 * @license MIT
 */

class CaptchaBuilder
{
    /**
     * @var resource 验证码图片
     */
    protected $image;
    /**
     * @var string 验证码文字
     */
    protected $text ;
    /**
     * @var string 随机字符
     */
    protected $characters = '2346789abcdefghjmnpqrtuxyzABCDEFGHJMNPQRTUXYZ';
    /**
     * @var int 图片宽度
     */
    protected $width = 150;
    /**
     * @var int 图片高度
     */
    protected $height = 40;

    private $fonts = [];
    /**
     * @var int 验证码字符的个数
     */
    private $number = 4;
    /**
     * @var int 字体大小
     */
    private $fontSize = 24;
    /**
     * @var string 验证码字体
     */
    private $textFont;

    private $noiseLevel = 30;

    private $backColor;
    /**
     * @var bool 是否添加干扰线
     */
    private $isDrawLine = false;
    /**
     * @var bool 是否启用曲线
     */
    private $isDrawCurve = true;
    /**
     * @var bool 是否启用背景噪音
     */
    private $isDrawNoise = true;


    public function __construct()
    {
        $this->initialize([]);
    }

    public function initialize(array $config){

        $this->width = isset($config['width']) ? (int)$config['width'] : $this->width;
        $this->height = isset($config['height']) ? (int)$config['height'] : 40;
        $this->number = isset($config['number']) ? (int)$config['number'] : 4;
        $this->fontSize = max(8, intval($this->width / floatval($this->number * 1.5)));
        isset($config['line']) && $this->isDrawLine = boolval($config['line']);
        isset($config['curve']) && $this->isDrawCurve = boolval($config['curve']);
        isset($config['noise']) && $this->isDrawNoise = boolval($config['noise']);

        if(isset($config['fonts']) && empty($config['fonts']) === false){
            $this->fonts = $config['fonts'];
        }else {
            // 发布包字体位于 assets/fonts，先使用明确路径，避免初始化时扫描不存在的 inc/fonts。
            $defaultFonts = [
                WAYU_ABS_DIR . '/assets/fonts/G8321-Bold.ttf',
                WAYU_ABS_DIR . '/assets/fonts/G8321-Light.ttf',
            ];
            $this->fonts = array_values(array_filter($defaultFonts, function ($font) {
                return is_file($font) && is_readable($font);
            }));
            if (empty($this->fonts)) {
                $fontDir = __DIR__ . '/fonts/';
                if (is_dir($fontDir) && is_readable($fontDir)) {
                    $scan_dir = @scandir($fontDir);
                    if (is_array($scan_dir)) {
                        $this->fonts = array_values(array_filter($scan_dir, function ($file) use ($fontDir) {
                            return is_file($fontDir . $file) && strcasecmp(pathinfo($file, PATHINFO_EXTENSION), 'ttf') === 0;
                        }));
                        foreach ($this->fonts as &$font) {
                            $font = $fontDir . $font;
                        }
                        unset($font);
                    }
                }
            }
        }
        $this->noiseLevel = max(1, (int)ceil(($this->width * $this->height) / 2200));
    }

    public function create()
    {
        $this->image = imagecreatetruecolor($this->width, $this->height);

        list($red, $green, $blue) = $this->getLightColor();

        $this->backColor = imagecolorallocate($this->image, $red, $green, $blue);

        imagefill($this->image,0,0,$this->backColor);
        if (empty($this->fonts)) {
            throw new \Exception(__('字体不存在', WAYU));
        }

        $this->textFont = $this->fonts[self::randomInt(0, count($this->fonts) - 1)];

        $this->isDrawNoise && $this->drawNoise();

        if($this->isDrawLine){
            $square = $this->width * $this->height;
            $minEffects = max(1, (int)ceil($square / 3000));
            $maxEffects = max($minEffects, (int)floor($square / 2000));
            $effects = self::randomInt($minEffects, $maxEffects);
            for ($e = 0; $e < $effects; $e++) {
                $this->drawLine($this->image, $this->width, $this->height);
            }
        }
        $this->isDrawCurve && $this->drawSineLine();

        $codeNX = max(2, (int)round($this->fontSize * 0.35));
        $code = [];

        for ($i = 0; $i < $this->number; $i++) {
            $code[$i] = $this->characters[self::randomInt(0, strlen($this->characters) - 1)];
            list($red, $green, $blue) = $this->getDeepColor();
            $color = imagecolorallocate($this->image, $red, $green, $blue);
            imagettftext(
                $this->image,
                $this->fontSize,
                self::randomInt(-18, 18),
                $codeNX,
                (int)round(($this->height + $this->fontSize) / 2),
                $color,
                $this->textFont,
                $code[$i]
            );
            $codeNX += (int)ceil($this->fontSize * 1.15);
        }

        $this->text = strtolower(implode('',$code));
        return $this;
    }

    public function save($filename, $quality)
    {
        return imagepng($this->image,$filename,$quality);
    }

    public function output($quality = 1)
    {
        header('Cache-Control: private, max-age=0, no-store, no-cache, must-revalidate');
        header('Cache-Control: post-check=0, pre-check=0', false);
        header('Pragma: no-cache');
        header("content-type: image/png");
        header('X-Content-Type-Options: nosniff');
        imagepng($this->image,null,$quality);
    }

    public function getText()
    {
        return $this->text;
    }

    public function destroy()
    {
        // PHP 8 起 GD 图像由垃圾回收器自动释放；避免 PHP 8.5 的 imagedestroy 弃用提示。
        $this->image = null;
    }
    public function __destruct()
    {
        $this->destroy();
    }

    private function getFontColor()
    {
        list($red, $green, $blue) = $this->getDeepColor();

        return imagecolorallocate($this->image, $red, $green, $blue);
    }
    /**
     *  画曲线
     */
    protected function drawSineLine() {
        $px = $py = 0;

        // 曲线前部分
        $A = self::randomInt(1, (int)ceil($this->height/2));                  // 振幅
        $b = self::randomInt((int)floor(-$this->height/4), (int)ceil($this->height/4));   // Y轴方向偏移量
        $f = self::randomInt((int)floor(-$this->height/4), (int)ceil($this->height/4));   // X轴方向偏移量
        $T = self::randomInt($this->height, $this->width*2);  // 周期
        $w = (2* M_PI)/$T;

        $px1 = 0;  // 曲线横坐标起始位置
        $px2 = self::randomInt((int)floor($this->width/2), (int)ceil($this->width * 0.8));  // 曲线横坐标结束位置

        $color = imagecolorallocate($this->image, self::randomInt(160, 205), self::randomInt(160, 205), self::randomInt(160, 205));

        for ($px=$px1; $px<=$px2; $px = $px + 1) {
            if ($w!=0) {
                $py = $A * sin($w*$px + $f)+ $b + $this->height/2;  // y = Asin(ωx+φ) + b
                $i = (int) ($this->fontSize/5);
                while ($i > 0) {
                    imagesetpixel($this->image, (int)($px + $i), (int)round($py + $i), $color);  // 这里(while)循环画像素点比imagettftext和imagestring用字体大小一次画出（不用这while循环）性能要好很多
                    $i--;
                }
            }
        }

        // 曲线后部分
        $A = self::randomInt(1, (int)ceil($this->height/2));                  // 振幅
        $f = self::randomInt((int)floor(-$this->height/4), (int)ceil($this->height/4));   // X轴方向偏移量
        $T = self::randomInt($this->height, $this->width*2);  // 周期
        $w = (2* M_PI)/$T;
        $b = $py - $A * sin($w*$px + $f) - $this->height/2;
        $px1 = $px2;
        $px2 = $this->width;

        for ($px=$px1; $px<=$px2; $px=$px+ 1) {
            if ($w!=0) {
                $py = $A * sin($w*$px + $f)+ $b + $this->height/2;  // y = Asin(ωx+φ) + b
                $i = (int) ($this->fontSize/5);
                while ($i > 0) {
                    imagesetpixel($this->image, (int)($px + $i), (int)round($py + $i), $color);
                    $i--;
                }
            }
        }
    }

    /**
     * Draw lines over the image
     */
    protected function drawLine($image, $width, $height, $tcol = null)
    {
        if ($tcol === null) {
            $tcol = imagecolorallocate($image, self::randomInt(100, 255), self::randomInt(100, 255), self::randomInt(100, 255));
        }
        if (self::randomInt(0, 1)) { // Horizontal
            $Xa   = self::randomInt(0, (int)floor($width/2));
            $Ya   = self::randomInt(0, (int)$height);
            $Xb   = self::randomInt((int)ceil($width/2), (int)$width);
            $Yb   = self::randomInt(0, (int)$height);
        } else { // Vertical
            $Xa   = self::randomInt(0, $width);
            $Ya   = self::randomInt(0, (int)floor($height/2));
            $Xb   = self::randomInt(0, (int)$width);
            $Yb   = self::randomInt((int)ceil($height/2), (int)$height);
        }
        imagesetthickness($image, self::randomInt(1, 3));
        imageline($image, $Xa, $Ya, $Xb, $Yb, $tcol);
    }

    /**
     * 画杂点
     * 往图片上写不同颜色的字母或数字
     */
    private function drawNoise() {

        $codeSet = '2345678abcdefhijkmnpqrstuvwxyz';
        for($i = 0; $i < $this->noiseLevel; $i++){
            list($red,$green,$blue) = $this->getLightColor();

            //杂点颜色
            $noiseColor = imagecolorallocate($this->image, $red,$green,$blue);
            for($j = 0; $j < 5; $j++) {
                // 绘杂点
                imagestring($this->image, 5, self::randomInt(-10, $this->width),  self::randomInt(-10, $this->height), $codeSet[self::randomInt(0, 29)], $noiseColor);
            }
        }
    }

    /**
     * 获取随机浅色
     * @return array
     */
    private function getLightColor()
    {
        $colors[0] = 230 + self::randomInt(0, 25);
        $colors[1] = 230 + self::randomInt(0, 25);
        $colors[2] = 230 + self::randomInt(0, 25);

        return $colors;
    }

    /**
     * 获取随机颜色
     * @return array
     */
    private function getRandColor()
    {
        $red = self::randomInt(20, 105);
        $green = self::randomInt(20, 105);

        if($red + $green > 150){
            $blue = self::randomInt(20, 90);
        }else{
            $blue = self::randomInt(60, 130) - min(40, $green + $red);
        }
        return [$red,$green,$blue];
    }

    /**
     * 获取随机深色
     * @return array
     */
    private function getDeepColor()
    {
        return $this->getRandColor();
    }

    /**
     * 使用 CSPRNG 生成随机整数，避免验证码字符可预测。
     */
    private static function randomInt($min, $max): int
    {
        $min = (int)ceil($min);
        $max = (int)floor($max);
        if ($max < $min) {
            $tmp = $min;
            $min = $max;
            $max = $tmp;
        }
        return random_int($min, $max);
    }
}
