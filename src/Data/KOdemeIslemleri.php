<?php

namespace FurkanMeclis\SuratKargo\Data;

class KOdemeIslemleri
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
     * @var \DateTime $baslangicTarihi
     */
    protected $baslangicTarihi = null;

    /**
     * @var \DateTime $bitisTarihi
     */
    protected $bitisTarihi = null;

    /**
     * @param string $cariKodu
     * @param string $WebPassword
     * @param \DateTime $baslangicTarihi
     * @param \DateTime $bitisTarihi
     */
    public function __construct($cariKodu, $WebPassword, \DateTime $baslangicTarihi, \DateTime $bitisTarihi)
    {
      $this->cariKodu = $cariKodu;
      $this->WebPassword = $WebPassword;
      $this->baslangicTarihi = $baslangicTarihi->format(\DateTime::ATOM);
      $this->bitisTarihi = $bitisTarihi->format(\DateTime::ATOM);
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
     * @return \FurkanMeclis\SuratKargo\Data\KOdemeIslemleri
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
     * @return \FurkanMeclis\SuratKargo\Data\KOdemeIslemleri
     */
    public function setWebPassword($WebPassword)
    {
      $this->WebPassword = $WebPassword;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBaslangicTarihi()
    {
      if ($this->baslangicTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->baslangicTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $baslangicTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KOdemeIslemleri
     */
    public function setBaslangicTarihi(\DateTime $baslangicTarihi)
    {
      $this->baslangicTarihi = $baslangicTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBitisTarihi()
    {
      if ($this->bitisTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->bitisTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $bitisTarihi
     * @return \FurkanMeclis\SuratKargo\Data\KOdemeIslemleri
     */
    public function setBitisTarihi(\DateTime $bitisTarihi)
    {
      $this->bitisTarihi = $bitisTarihi->format(\DateTime::ATOM);
      return $this;
    }

}
