<?php
define('FPDF_VERSION','1.86');
class FPDF {
protected $page,$n,$offsets,$buffer,$pages,$state,$k,$DefOrientation,$CurOrientation;
protected $StdPageSizes,$DefPageSize,$CurPageSize,$CurRotation,$PageInfo,$wPt,$hPt,$w,$h;
protected $lMargin,$tMargin,$rMargin,$bMargin,$cMargin,$x,$y,$lasth,$LineWidth;
protected $fonts,$FontFamily,$FontStyle,$FontSizePt,$FontSize;
protected $DrawColor,$FillColor,$TextColor,$ColorFlag,$ws,$images;
protected $AutoPageBreak,$PageBreakTrigger,$InHeader=false,$InFooter=false,$AliasNbPages,$ZoomMode,$LayoutMode,$metadata,$PDFVersion;
protected $underline=false,$CurrentFont;
function __construct($o='P',$u='mm',$s='A4'){
    $this->state=0;$this->page=0;$this->n=2;$this->buffer='';$this->pages=[];$this->PageInfo=[];
    $this->fonts=[];$this->images=[];$this->lasth=0;$this->FontFamily='';$this->FontStyle='';$this->FontSizePt=12;
    $this->DrawColor='0 G';$this->FillColor='0 g';$this->TextColor='0 g';$this->ColorFlag=false;$this->ws=0;
    if($u=='pt')$this->k=1;elseif($u=='mm')$this->k=72/25.4;elseif($u=='cm')$this->k=72/2.54;else $this->k=72;
    $this->StdPageSizes=['a3'=>[841.89,1190.55],'a4'=>[595.28,841.89],'a5'=>[420.94,595.28],'letter'=>[612,792],'legal'=>[612,1008]];
    $s=$this->_getpagesize($s);$this->DefPageSize=$s;$this->CurPageSize=$s;
    $o=strtolower($o);
    if($o=='p'||$o=='portrait'){$this->DefOrientation='P';$this->w=$s[0];$this->h=$s[1];}
    else{$this->DefOrientation='L';$this->w=$s[1];$this->h=$s[0];}
    $this->CurOrientation=$this->DefOrientation;$this->wPt=$this->w*$this->k;$this->hPt=$this->h*$this->k;$this->CurRotation=0;
    $m=28.35/$this->k;$this->SetMargins($m,$m);$this->cMargin=$m/10;$this->LineWidth=.567/$this->k;
    $this->SetAutoPageBreak(true,2*$m);$this->ZoomMode='default';$this->LayoutMode='default';
    $this->metadata=['Producer'=>'FPDF '.FPDF_VERSION,'CreationDate'=>'D:'.@date('YmdHis')];$this->PDFVersion='1.3';
}
function SetMargins($l,$t,$r=-1){$this->lMargin=$l;$this->tMargin=$t;if($r==-1)$r=$l;$this->rMargin=$r;}
function SetLeftMargin($m){$this->lMargin=$m;}
function SetAutoPageBreak($a,$m=0){$this->AutoPageBreak=$a;$this->bMargin=$m;$this->PageBreakTrigger=$this->h-$m;}
function AliasNbPages($a='{nb}'){$this->AliasNbPages=$a;}
function Error($m){throw new Exception('FPDF error: '.$m);}
function Open(){$this->state=1;}
function Close(){
    if($this->state==3)return;if($this->page==0)$this->AddPage();
    $this->InFooter=true;$this->Footer();$this->InFooter=false;$this->_endpage();$this->_enddoc();
}
function AddPage($o='',$s='',$r=0){
    if($this->state==3)$this->Error('Document closed');
    $fam=$this->FontFamily;$sty=$this->FontStyle;$fsz=$this->FontSizePt;
    $lw=$this->LineWidth;$dc=$this->DrawColor;$fc=$this->FillColor;$tc=$this->TextColor;$cf=$this->ColorFlag;
    if($this->page>0){$this->InFooter=true;$this->Footer();$this->InFooter=false;$this->_endpage();}
    $this->_beginpage($o,$s,$r);$this->_out('2 J');$this->LineWidth=$lw;$this->_out(sprintf('%.2F w',$lw*$this->k));
    if($fam)$this->SetFont($fam,$sty,$fsz);
    $this->DrawColor=$dc;if($dc!='0 G')$this->_out($dc);
    $this->FillColor=$fc;if($fc!='0 g')$this->_out($fc);
    $this->TextColor=$tc;$this->ColorFlag=$cf;
    $this->InHeader=true;$this->Header();$this->InHeader=false;
    if($this->LineWidth!=$lw){$this->LineWidth=$lw;$this->_out(sprintf('%.2F w',$lw*$this->k));}
    if($fam)$this->SetFont($fam,$sty,$fsz);
    if($this->DrawColor!=$dc){$this->DrawColor=$dc;$this->_out($dc);}
    if($this->FillColor!=$fc){$this->FillColor=$fc;$this->_out($fc);}
    $this->TextColor=$tc;$this->ColorFlag=$cf;
}
function Header(){}
function Footer(){}
function PageNo(){return $this->page;}
function SetDrawColor($r,$g=-1,$b=-1){if($g==-1)$this->DrawColor=sprintf('%.3F G',$r/255);else $this->DrawColor=sprintf('%.3F %.3F %.3F RG',$r/255,$g/255,$b/255);if($this->page>0)$this->_out($this->DrawColor);}
function SetFillColor($r,$g=-1,$b=-1){if($g==-1)$this->FillColor=sprintf('%.3F g',$r/255);else $this->FillColor=sprintf('%.3F %.3F %.3F rg',$r/255,$g/255,$b/255);$this->ColorFlag=($this->FillColor!=$this->TextColor);if($this->page>0)$this->_out($this->FillColor);}
function SetTextColor($r,$g=-1,$b=-1){if($g==-1)$this->TextColor=sprintf('%.3F g',$r/255);else $this->TextColor=sprintf('%.3F %.3F %.3F rg',$r/255,$g/255,$b/255);$this->ColorFlag=($this->FillColor!=$this->TextColor);}
function GetStringWidth($s){$s=(string)$s;$cw=&$this->CurrentFont['cw'];$w=0;$l=strlen($s);for($i=0;$i<$l;$i++)$w+=$cw[ord($s[$i])]??500;return $w*$this->FontSize/1000;}
function SetLineWidth($w){$this->LineWidth=$w;if($this->page>0)$this->_out(sprintf('%.2F w',$w*$this->k));}
function Line($x1,$y1,$x2,$y2){$this->_out(sprintf('%.2F %.2F m %.2F %.2F l S',$x1*$this->k,($this->h-$y1)*$this->k,$x2*$this->k,($this->h-$y2)*$this->k));}
function Rect($x,$y,$w,$h,$style=''){$op=$style=='F'?'f':($style=='FD'||$style=='DF'?'B':'S');$this->_out(sprintf('%.2F %.2F %.2F %.2F re %s',$x*$this->k,($this->h-$y)*$this->k,$w*$this->k,-$h*$this->k,$op));}
function SetFont($fam,$sty='',$sz=0){
    if($fam=='')$fam=$this->FontFamily;else $fam=strtolower($fam);
    $sty=strtoupper($sty);
    if(strpos($sty,'U')!==false){$this->underline=true;$sty=str_replace('U','',$sty);}else $this->underline=false;
    if($sty=='IB')$sty='BI';if($sz==0)$sz=$this->FontSizePt;
    if($this->FontFamily==$fam&&$this->FontStyle==$sty&&$this->FontSizePt==$sz)return;
    $fk=$fam.$sty;
    if(!isset($this->fonts[$fk])){
        $nm=$this->_fname($fam,$sty);$i=count($this->fonts)+1;
        $this->fonts[$fk]=['i'=>$i,'name'=>$nm,'up'=>-100,'ut'=>50,'cw'=>$this->_cw(),'n'=>0];
    }
    $this->FontFamily=$fam;$this->FontStyle=$sty;$this->FontSizePt=$sz;$this->FontSize=$sz/$this->k;
    $this->CurrentFont=&$this->fonts[$fk];
    if($this->page>0)$this->_out(sprintf('BT /F%d %.2F Tf ET',$this->CurrentFont['i'],$this->FontSizePt));
}
protected function _fname($f,$s){
    $m=['helvetica'=>'Helvetica','helveticab'=>'Helvetica-Bold','helveticai'=>'Helvetica-Oblique','helveticabi'=>'Helvetica-BoldOblique',
        'times'=>'Times-Roman','timesb'=>'Times-Bold','timesi'=>'Times-Italic','timesbi'=>'Times-BoldItalic',
        'courier'=>'Courier','courierb'=>'Courier-Bold','symbol'=>'Symbol','zapfdingbats'=>'ZapfDingbats'];
    return $m[$f.strtolower($s)]??($m[$f]??'Helvetica');
}
protected function _cw(){
    $w=array_fill(0,256,278);
    foreach([32=>278,33=>278,34=>355,35=>556,36=>556,40=>333,41=>333,44=>278,45=>333,46=>278,47=>278,
             48=>556,49=>556,50=>556,51=>556,52=>556,53=>556,54=>556,55=>556,56=>556,57=>556,58=>278,
             65=>667,66=>667,67=>722,68=>722,69=>667,70=>611,71=>778,72=>722,73=>278,74=>500,75=>667,
             76=>556,77=>833,78=>722,79=>778,80=>667,81=>778,82=>722,83=>667,84=>611,85=>722,86=>667,
             87=>944,88=>667,89=>667,90=>611,97=>556,98=>556,99=>500,100=>556,101=>556,102=>278,103=>556,
             104=>556,105=>222,106=>222,107=>500,108=>222,109=>833,110=>556,111=>556,112=>556,113=>556,
             114=>333,115=>500,116=>278,117=>556,118=>500,119=>722,120=>500,121=>500,122=>500] as $c=>$v)$w[$c]=$v;
    return $w;
}
function SetFontSize($s){if($this->FontSizePt==$s)return;$this->FontSizePt=$s;$this->FontSize=$s/$this->k;if($this->page>0)$this->_out(sprintf('BT /F%d %.2F Tf ET',$this->CurrentFont['i'],$this->FontSizePt));}
function GetX(){return $this->x;}function SetX($x){$this->x=$x>=0?$x:$this->w+$x;}
function GetY(){return $this->y;}function SetY($y,$rx=true){if($y>=0)$this->y=$y;else $this->y=$this->h+$y;if($rx)$this->x=$this->lMargin;}
function SetXY($x,$y){$this->SetX($x);$this->SetY($y,false);}
function Ln($h=null){$this->x=$this->lMargin;$this->y+=($h===null?$this->lasth:$h);}
function Cell($w,$h=0,$txt='',$border=0,$ln=0,$align='',$fill=false,$link=''){
    $k=$this->k;
    if($this->y+$h>$this->PageBreakTrigger&&!$this->InHeader&&!$this->InFooter&&$this->AutoPageBreak){
        $x=$this->x;$this->AddPage($this->CurOrientation,$this->CurPageSize,$this->CurRotation);$this->x=$x;
    }
    if($w==0)$w=$this->w-$this->rMargin-$this->x;
    $s='';
    if($fill||$border==1){$op=$fill?($border==1?'B':'f'):'S';$s=sprintf('%.2F %.2F %.2F %.2F re %s ',$this->x*$k,($this->h-$this->y)*$k,$w*$k,-$h*$k,$op);}
    if(is_string($border)){$x=$this->x;$y=$this->y;
        if(strpos($border,'L')!==false)$s.=sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$k,($this->h-$y)*$k,$x*$k,($this->h-($y+$h))*$k);
        if(strpos($border,'T')!==false)$s.=sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$k,($this->h-$y)*$k,($x+$w)*$k,($this->h-$y)*$k);
        if(strpos($border,'R')!==false)$s.=sprintf('%.2F %.2F m %.2F %.2F l S ',($x+$w)*$k,($this->h-$y)*$k,($x+$w)*$k,($this->h-($y+$h))*$k);
        if(strpos($border,'B')!==false)$s.=sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$k,($this->h-($y+$h))*$k,($x+$w)*$k,($this->h-($y+$h))*$k);
    }
    if($txt!==''){
        if(!isset($this->CurrentFont))$this->Error('No font');
        if($align=='R')$dx=$w-$this->cMargin-$this->GetStringWidth($txt);
        elseif($align=='C')$dx=($w-$this->GetStringWidth($txt))/2;
        else $dx=$this->cMargin;
        if($this->ColorFlag)$s.='q '.$this->TextColor.' ';
        $s.=sprintf('BT %.2F %.2F Td (%s) Tj ET',($this->x+$dx)*$k,($this->h-($this->y+.5*$h+.3*$this->FontSize))*$k,$this->_escape($txt));
        if($this->ColorFlag)$s.=' Q';
    }
    if($s)$this->_out($s);
    $this->lasth=$h;
    if($ln>0){$this->y+=$h;if($ln==1)$this->x=$this->lMargin;}else $this->x+=$w;
}
function MultiCell($w,$h,$txt,$border=0,$align='J',$fill=false){
    if(!isset($this->CurrentFont))$this->Error('No font');
    $cw=&$this->CurrentFont['cw'];
    if($w==0)$w=$this->w-$this->rMargin-$this->x;
    $wmax=$w-2*$this->cMargin;$s=str_replace("\r",'',(string)$txt);$nb=strlen($s);
    if($nb>0&&$s[$nb-1]=="\n")$nb--;
    $b=0;if($border){if($border==1){$border='LTRB';$b='LRT';$b2='LR';}else{$b2='';if(strpos($border,'L')!==false)$b2.='L';if(strpos($border,'R')!==false)$b2.='R';$b=strpos($border,'T')!==false?$b2.'T':$b2;}}
    $sep=-1;$i=0;$j=0;$l=0;$ns=0;$nl=1;
    while($i<$nb){
        $c=$s[$i];
        if($c=="\n"){if($this->ws>0){$this->ws=0;$this->_out('0 Tw');}$this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);$i++;$sep=-1;$j=$i;$l=0;$ns=0;$nl++;if($border&&$nl==2)$b=$b2;continue;}
        if($c==' '){$sep=$i;$ls=$l;$ns++;}
        $l+=$cw[ord($c)]??500;
        if($l>$wmax*1000/$this->FontSize){
            if($sep==-1){if($i==$j)$i++;$this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);}
            else{if($align=='J'){$this->ws=($ns>1)?(($wmax-$ls/1000*$this->FontSize)/($ns-1)):0;$this->_out(sprintf('%.3F Tw',$this->ws*$this->k));}$this->Cell($w,$h,substr($s,$j,$sep-$j),$b,2,$align,$fill);$i=$sep+1;}
            $sep=-1;$j=$i;$l=0;$ns=0;$nl++;if($border&&$nl==2)$b=$b2;
        }else $i++;
    }
    if($this->ws>0){$this->ws=0;$this->_out('0 Tw');}
    if($border&&strpos($border,'B')!==false)$b.='B';
    $this->Cell($w,$h,substr($s,$j,$i-$j),$b,2,$align,$fill);$this->x=$this->lMargin;
}
function Image($file,$x=null,$y=null,$w=0,$h=0,$type='',$link=''){
    if(!isset($this->images[$file])){
        if($type==''){$pos=strrpos($file,'.');if(!$pos)$this->Error('No ext');$type=substr($file,$pos+1);}
        $type=strtolower($type);if($type=='jpeg')$type='jpg';
        $mtd='_parse'.$type;if(!method_exists($this,$mtd))$this->Error('Unsupported: '.$type);
        $info=$this->$mtd($file);$info['i']=count($this->images)+1;$this->images[$file]=$info;
    }else $info=$this->images[$file];
    if($w==0&&$h==0){$w=$info['w']/$this->k;$h=$info['h']/$this->k;}
    elseif($w==0)$w=$h*$info['w']/$info['h'];elseif($h==0)$h=$w*$info['h']/$info['w'];
    if($x===null)$x=$this->x;
    if($y===null){if($this->y+$h>$this->PageBreakTrigger&&!$this->InHeader&&!$this->InFooter&&$this->AutoPageBreak){$x2=$this->x;$this->AddPage($this->CurOrientation,$this->CurPageSize,$this->CurRotation);$this->x=$x2;}$y=$this->y;$this->y+=$h;}
    $this->_out(sprintf('q %.2F 0 0 %.2F %.2F %.2F cm /I%d Do Q',$w*$this->k,$h*$this->k,$x*$this->k,($this->h-($y+$h))*$this->k,$info['i']));
}
protected function _parsejpg($f){$a=getimagesize($f);$cs=(!isset($a['channels'])||$a['channels']==3)?'DeviceRGB':($a['channels']==4?'DeviceCMYK':'DeviceGray');return['w'=>$a[0],'h'=>$a[1],'cs'=>$cs,'bpc'=>$a['bits']??8,'f'=>'DCTDecode','data'=>file_get_contents($f)];}
protected function _parsepng($f){$fp=fopen($f,'rb');$i=$this->_parsepngstream($fp,$f);fclose($fp);return $i;}
protected function _parsepngstream($f,$file){
    $this->_readstream($f,8);$this->_readstream($f,4);$this->_readstream($f,4);
    $w=$this->_readint($f);$h=$this->_readint($f);$bpc=ord($this->_readstream($f,1));
    $ct=ord($this->_readstream($f,1));
    if($ct==0||$ct==4)$cs='DeviceGray';elseif($ct==2||$ct==6)$cs='DeviceRGB';else $cs='Indexed';
    $this->_readstream($f,3);$this->_readstream($f,4);
    $dp='/Predictor 15 /Colors '.($cs=='DeviceRGB'?3:1).' /BitsPerComponent '.$bpc.' /Columns '.$w;
    $pal='';$trns='';$data='';
    do{$n=$this->_readint($f);$type=$this->_readstream($f,4);
        if($type=='PLTE'){$pal=$this->_readstream($f,$n);$this->_readstream($f,4);}
        elseif($type=='tRNS'){$t=$this->_readstream($f,$n);if($ct==0)$trns=[ord(substr($t,1,1))];elseif($ct==2)$trns=[ord(substr($t,1,1)),ord(substr($t,3,1)),ord(substr($t,5,1))];else{$pos=strpos($t,chr(0));if($pos!==false)$trns=[$pos];}$this->_readstream($f,4);}
        elseif($type=='IDAT'){$data.=$this->_readstream($f,$n);$this->_readstream($f,4);}
        elseif($type=='IEND')break;else $this->_readstream($f,$n+4);
    }while($n);
    $info=['w'=>$w,'h'=>$h,'cs'=>$cs,'bpc'=>$bpc,'f'=>'FlateDecode','dp'=>$dp,'pal'=>$pal,'trns'=>$trns];
    if($ct>=4){
        $data=gzuncompress($data);$color='';$alpha='';
        if($ct==4){$len=2*$w;for($i=0;$i<$h;$i++){$pos=(1+$len)*$i;$color.=$data[$pos];$alpha.=$data[$pos];$line=substr($data,$pos+1,$len);$color.=preg_replace('/(.)./s','$1',$line);$alpha.=preg_replace('/.(.)/s','$1',$line);}}
        else{$len=4*$w;for($i=0;$i<$h;$i++){$pos=(1+$len)*$i;$color.=$data[$pos];$alpha.=$data[$pos];$line=substr($data,$pos+1,$len);$color.=preg_replace('/(.{3})./s','$1',$line);$alpha.=preg_replace('/.{3}(.)/s','$1',$line);}}
        unset($data);$data=gzcompress($color);$info['smask']=gzcompress($alpha);$this->PDFVersion='1.4';if($ct==4)$info['cs']='DeviceGray';
    }
    $info['data']=$data;return $info;
}
protected function _readstream($f,$n){$res='';while($n>0&&!feof($f)){$s=fread($f,$n);$n-=strlen($s);$res.=$s;}return $res;}
protected function _readint($f){$a=unpack('Ni',$this->_readstream($f,4));return $a['i'];}
function Output($dest='',$name=''){
    $this->Close();
    if(strlen($name)==1&&strlen($dest)!=1){$t=$dest;$dest=$name;$name=$t;}
    if($dest=='')$dest='I';
    if($dest=='I'||$dest=='D'){header('Content-Type: application/pdf');header('Content-Length: '.strlen($this->buffer));header('Content-Disposition: '.($dest=='D'?'attachment':'inline').'; filename="'.basename($name).'"');header('Cache-Control: private, max-age=0, must-revalidate');echo $this->buffer;}
    elseif($dest=='F'){file_put_contents($name,$this->buffer);}
    elseif($dest=='S'){return $this->buffer;}
    return '';
}
protected function _beginpage($o,$s,$r){
    $this->page++;$this->pages[$this->page]='';$this->PageInfo[$this->page]=[];
    $this->state=2;$this->x=$this->lMargin;$this->y=$this->tMargin;$this->FontFamily='';
    if($o=='')$o=$this->DefOrientation;else $o=strtoupper($o[0]);
    if($s=='')$s=$this->DefPageSize;else $s=$this->_getpagesize($s);
    if($o!=$this->CurOrientation||$s[0]!=$this->CurPageSize[0]||$s[1]!=$this->CurPageSize[1]){
        if($o=='P'){$this->w=$s[0];$this->h=$s[1];}else{$this->w=$s[1];$this->h=$s[0];}
        $this->wPt=$this->w*$this->k;$this->hPt=$this->h*$this->k;$this->PageBreakTrigger=$this->h-$this->bMargin;
        $this->CurOrientation=$o;$this->CurPageSize=$s;
    }
    if($o!=$this->DefOrientation||$s[0]!=$this->DefPageSize[0]||$s[1]!=$this->DefPageSize[1])$this->PageInfo[$this->page]['size']=[$this->wPt,$this->hPt];
    $this->CurRotation=$r;
}
protected function _endpage(){$this->state=1;}
protected function _getpagesize($s){if(is_string($s)){$s=strtolower($s);$a=$this->StdPageSizes[$s];return[$a[0]/$this->k,$a[1]/$this->k];}return[$s[0]/$this->k,$s[1]/$this->k];}
protected function _escape($s){return str_replace(['\\','(',')',"\r"],['\\\\','\\(','\\)','\\r'],$s);}
protected function _textstring($s){return'('.$this->_escape($s).')';}
protected function _out($s){if($this->state==2)$this->pages[$this->page].=$s."\n";else $this->buffer.=$s."\n";}
protected function _enddoc(){$this->_putpages();$this->_putresources();$this->_out('%%EOF');$this->state=3;}
protected function _putpages(){
    $nb=$this->page;
    if(!empty($this->AliasNbPages))for($n=1;$n<=$nb;$n++)$this->pages[$n]=str_replace($this->AliasNbPages,$nb,$this->pages[$n]);
    $kids='';
    for($n=1;$n<=$nb;$n++){
        $this->_newobj();$this->_out('<</Type /Page /Parent 1 0 R');
        if(isset($this->PageInfo[$n]['size']))$this->_out(sprintf('/MediaBox [0 0 %.2F %.2F]',$this->PageInfo[$n]['size'][0],$this->PageInfo[$n]['size'][1]));
        $this->_out('/Resources 2 0 R /Contents '.($this->n+1).' 0 R>>');$this->_out('endobj');
        $kids.=$this->n.' 0 R ';
        $this->_newobj();$p=$this->pages[$n];$this->_out('<</Length '.strlen($p).'>>');$this->_putstream($p);$this->_out('endobj');
    }
    $this->offsets[1]=strlen($this->buffer);$this->_out('1 0 obj');
    $this->_out('<</Type /Pages /Kids ['.$kids.'] /Count '.$nb);
    $this->_out(sprintf('/MediaBox [0 0 %.2F %.2F]',$this->wPt,$this->hPt));$this->_out('>>');$this->_out('endobj');
}
protected function _putresources(){
    $this->_putfonts();$this->_putimages();
    $this->offsets[2]=strlen($this->buffer);$this->_out('2 0 obj');
    $this->_out('<</ProcSet [/PDF /Text /ImageB /ImageC /ImageI] /Font <<');
    foreach($this->fonts as $f)$this->_out('/F'.$f['i'].' '.$f['n'].' 0 R');
    $this->_out('>>');
    if(!empty($this->images)){$this->_out('/XObject <<');foreach($this->images as $img)$this->_out('/I'.$img['i'].' '.$img['n'].' 0 R');$this->_out('>>');}
    $this->_out('>>');$this->_out('endobj');
    $this->_putinfo();$this->_putcatalog();$this->_putheader();$this->_putxref();$this->_puttrailer();
}
protected function _putfonts(){foreach($this->fonts as &$f){$this->_newobj();$f['n']=$this->n;$this->_out('<</Type /Font /Subtype /Type1 /BaseFont /'.$f['name']);if($f['name']!='Symbol'&&$f['name']!='ZapfDingbats')$this->_out('/Encoding /WinAnsiEncoding');$this->_out('>>');$this->_out('endobj');}}
protected function _putimages(){
    foreach($this->images as &$img){
        $this->_newobj();$img['n']=$this->n;$this->_out('<</Type /XObject /Subtype /Image /Width '.$img['w'].' /Height '.$img['h']);
        if($img['cs']=='Indexed')$this->_out('/ColorSpace [/Indexed /DeviceRGB '.(strlen($img['pal'])/3-1).' '.($this->n+1).' 0 R]');
        else{$this->_out('/ColorSpace /'.$img['cs']);}
        $this->_out('/BitsPerComponent '.$img['bpc']);if(isset($img['f']))$this->_out('/Filter /'.$img['f']);
        if(isset($img['dp']))$this->_out('/DecodeParms <<'.$img['dp'].'>>');
        if(isset($img['trns'])&&is_array($img['trns'])){$trns='';foreach($img['trns'] as $t)$trns.=$t.' '.$t.' ';$this->_out('/Mask ['.$trns.']');}
        if(isset($img['smask']))$this->_out('/SMask '.($this->n+1).' 0 R');
        $this->_out('/Length '.strlen($img['data']).'>>');$this->_putstream($img['data']);$this->_out('endobj');
        if(isset($img['smask'])){$this->_newobj();$dp='/Predictor 15 /Colors 1 /BitsPerComponent 8 /Columns '.$img['w'];$this->_out('<</Type /XObject /Subtype /Image /Width '.$img['w'].' /Height '.$img['h'].' /ColorSpace /DeviceGray /BitsPerComponent 8 /Filter /FlateDecode /DecodeParms <<'.$dp.'>> /Length '.strlen($img['smask']).'>>');$this->_putstream($img['smask']);$this->_out('endobj');}
        if($img['cs']=='Indexed'){$this->_newobj();$pal=gzcompress($img['pal']);$this->_out('<</Filter /FlateDecode /Length '.strlen($pal).'>>');$this->_putstream($pal);$this->_out('endobj');}
    }
}
protected function _putinfo(){$this->_newobj();$this->_out('<<');foreach($this->metadata as $k=>$v)$this->_out('/'.$k.' '.$this->_textstring($v));$this->_out('>>');$this->_out('endobj');}
protected function _putcatalog(){$this->_newobj();$this->_out('<</Type /Catalog /Pages 1 0 R>>');$this->_out('endobj');}
protected function _putheader(){$this->buffer='%PDF-'.$this->PDFVersion."\n".$this->buffer;}
protected function _putxref(){$this->_out('xref');$this->_out('0 '.($this->n+1));$this->_out('0000000000 65535 f ');for($i=1;$i<=$this->n;$i++)$this->_out(sprintf('%010d 00000 n ',$this->offsets[$i]));}
protected function _puttrailer(){$this->_out('trailer');$this->_out('<</Size '.($this->n+1).' /Root '.$this->n.' 0 R /Info '.($this->n-1).' 0 R>>');$this->_out('startxref');$this->_out(strlen($this->buffer));$this->_out('%%EOF');}
protected function _putstream($d){$this->_out('stream');$this->buffer.=$d."\n";$this->_out('endstream');}
protected function _newobj($n=null){if($n===null)$n=++$this->n;$this->offsets[$n]=strlen($this->buffer);$this->_out($n.' 0 obj');}
}
