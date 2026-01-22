<?php

namespace FurkanMeclis\SuratKargo\Data;

class OdemeIslemleri
{

    /**
     * @var string $OdemeEvrakNo
     */
    protected $OdemeEvrakNo = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var ArrayOfOdemeIslemleriDetay $Detay
     */
    protected $Detay = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return string
     */
    public function getOdemeEvrakNo()
    {
      return $this->OdemeEvrakNo;
    }

    /**
     * @param string $OdemeEvrakNo
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleri
     */
    public function setOdemeEvrakNo($OdemeEvrakNo)
    {
      $this->OdemeEvrakNo = $OdemeEvrakNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleri
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return ArrayOfOdemeIslemleriDetay
     */
    public function getDetay()
    {
      return $this->Detay;
    }

    /**
     * @param ArrayOfOdemeIslemleriDetay $Detay
     * @return \FurkanMeclis\SuratKargo\Data\OdemeIslemleri
     */
    public function setDetay($Detay)
    {
      $this->Detay = $Detay;
      return $this;
    }

}
