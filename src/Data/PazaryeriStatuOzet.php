<?php

namespace FurkanMeclis\SuratKargo\Data;

class PazaryeriStatuOzet
{

    /**
     * @var string $CariKodu
     */
    protected $CariKodu = null;

    /**
     * @var string $Sifre
     */
    protected $Sifre = null;

    /**
     * @var \DateTime $BaslangicTarihi
     */
    protected $BaslangicTarihi = null;

    /**
     * @var \DateTime $BitisTarihi
     */
    protected $BitisTarihi = null;

    /**
     * @param string $CariKodu
     * @param string $Sifre
     * @param \DateTime $BaslangicTarihi
     * @param \DateTime $BitisTarihi
     */
    public function __construct($CariKodu, $Sifre, \DateTime $BaslangicTarihi, \DateTime $BitisTarihi)
    {
      $this->CariKodu = $CariKodu;
      $this->Sifre = $Sifre;
      $this->BaslangicTarihi = $BaslangicTarihi->format(\DateTime::ATOM);
      $this->BitisTarihi = $BitisTarihi->format(\DateTime::ATOM);
    }

    /**
     * @return string
     */
    public function getCariKodu()
    {
      return $this->CariKodu;
    }

    /**
     * @param string $CariKodu
     * @return \FurkanMeclis\SuratKargo\Data\PazaryeriStatuOzet
     */
    public function setCariKodu($CariKodu)
    {
      $this->CariKodu = $CariKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getSifre()
    {
      return $this->Sifre;
    }

    /**
     * @param string $Sifre
     * @return \FurkanMeclis\SuratKargo\Data\PazaryeriStatuOzet
     */
    public function setSifre($Sifre)
    {
      $this->Sifre = $Sifre;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBaslangicTarihi()
    {
      if ($this->BaslangicTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->BaslangicTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $BaslangicTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PazaryeriStatuOzet
     */
    public function setBaslangicTarihi(\DateTime $BaslangicTarihi)
    {
      $this->BaslangicTarihi = $BaslangicTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBitisTarihi()
    {
      if ($this->BitisTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->BitisTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $BitisTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PazaryeriStatuOzet
     */
    public function setBitisTarihi(\DateTime $BitisTarihi)
    {
      $this->BitisTarihi = $BitisTarihi->format(\DateTime::ATOM);
      return $this;
    }

}
