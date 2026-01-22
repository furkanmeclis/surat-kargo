<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargoBarkod
{

    /**
     * @var string $OzelKargoTakipNo
     */
    protected $OzelKargoTakipNo = null;

    /**
     * @var string $KargoTakipNo
     */
    protected $KargoTakipNo = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var ArrayOfKargoBarkodDetay $Detay
     */
    protected $Detay = null;

    /**
     * @var base64Binary $PdfBarkod
     */
    protected $PdfBarkod = null;

    /**
     * @var ArrayOfString $PpdBarkod
     */
    protected $PpdBarkod = null;

    /**
     * @var ArrayOfString $BarkodNo
     */
    protected $BarkodNo = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getOzelKargoTakipNo()
    {
      return $this->OzelKargoTakipNo;
    }

    /**
     * @param string $OzelKargoTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkod
     */
    public function setOzelKargoTakipNo($OzelKargoTakipNo)
    {
      $this->OzelKargoTakipNo = $OzelKargoTakipNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getKargoTakipNo()
    {
      return $this->KargoTakipNo;
    }

    /**
     * @param string $KargoTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkod
     */
    public function setKargoTakipNo($KargoTakipNo)
    {
      $this->KargoTakipNo = $KargoTakipNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getAciklama()
    {
      return $this->Aciklama;
    }

    /**
     * @param string $Aciklama
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkod
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return ArrayOfKargoBarkodDetay
     */
    public function getDetay()
    {
      return $this->Detay;
    }

    /**
     * @param ArrayOfKargoBarkodDetay $Detay
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkod
     */
    public function setDetay($Detay)
    {
      $this->Detay = $Detay;
      return $this;
    }

    /**
     * @return base64Binary
     */
    public function getPdfBarkod()
    {
      return $this->PdfBarkod;
    }

    /**
     * @param base64Binary $PdfBarkod
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkod
     */
    public function setPdfBarkod($PdfBarkod)
    {
      $this->PdfBarkod = $PdfBarkod;
      return $this;
    }

    /**
     * @return ArrayOfString
     */
    public function getPpdBarkod()
    {
      return $this->PpdBarkod;
    }

    /**
     * @param ArrayOfString $PpdBarkod
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkod
     */
    public function setPpdBarkod($PpdBarkod)
    {
      $this->PpdBarkod = $PpdBarkod;
      return $this;
    }

    /**
     * @return ArrayOfString
     */
    public function getBarkodNo()
    {
      return $this->BarkodNo;
    }

    /**
     * @param ArrayOfString $BarkodNo
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkod
     */
    public function setBarkodNo($BarkodNo)
    {
      $this->BarkodNo = $BarkodNo;
      return $this;
    }

}
