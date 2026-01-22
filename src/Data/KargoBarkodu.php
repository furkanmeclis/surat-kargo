<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargoBarkodu
{

    /**
     * @var string $cariKodu
     */
    protected $cariKodu = null;

    /**
     * @var string $WebPassword
     */
    protected $WebPassword = null;

    /**
     * @var string $ozelKargoTakipNo
     */
    protected $ozelKargoTakipNo = null;

    /**
     * @param string $cariKodu
     * @param string $WebPassword
     * @param string $ozelKargoTakipNo
     */
    public function __construct($cariKodu, $WebPassword, $ozelKargoTakipNo)
    {
      $this->cariKodu = $cariKodu;
      $this->WebPassword = $WebPassword;
      $this->ozelKargoTakipNo = $ozelKargoTakipNo;
    }

    /**
     * @return string
     */
    public function getCariKodu()
    {
      return $this->cariKodu;
    }

    /**
     * @param string $cariKodu
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodu
     */
    public function setCariKodu($cariKodu)
    {
      $this->cariKodu = $cariKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getWebPassword()
    {
      return $this->WebPassword;
    }

    /**
     * @param string $WebPassword
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodu
     */
    public function setWebPassword($WebPassword)
    {
      $this->WebPassword = $WebPassword;
      return $this;
    }

    /**
     * @return string
     */
    public function getOzelKargoTakipNo()
    {
      return $this->ozelKargoTakipNo;
    }

    /**
     * @param string $ozelKargoTakipNo
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkodu
     */
    public function setOzelKargoTakipNo($ozelKargoTakipNo)
    {
      $this->ozelKargoTakipNo = $ozelKargoTakipNo;
      return $this;
    }

}
