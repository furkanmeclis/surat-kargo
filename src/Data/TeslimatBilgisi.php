<?php

namespace FurkanMeclis\SuratKargo\Data;

class TeslimatBilgisi
{

    /**
     * @var \DateTime $TeslimatTarihi
     */
    protected $TeslimatTarihi = null;

    /**
     * @var string $TeslimAlan
     */
    protected $TeslimAlan = null;

    /**
     * @var \DateTime $SonHareketTarihi
     */
    protected $SonHareketTarihi = null;

    /**
     * @var string $SonDurum
     */
    protected $SonDurum = null;

    /**
     * @var string $SonBulunduguYer
     */
    protected $SonBulunduguYer = null;

    /**
     * @var string $SonHareket
     */
    protected $SonHareket = null;

    /**
     * @var int $TeslimatDurumu
     */
    protected $TeslimatDurumu = null;

    /**
     * @var string $TeslimatAciklamasi
     */
    protected $TeslimatAciklamasi = null;

    /**
     * @param \DateTime $TeslimatTarihi
     * @param \DateTime $SonHareketTarihi
     * @param int $TeslimatDurumu
     */
    public function __construct(\DateTime $TeslimatTarihi, \DateTime $SonHareketTarihi, $TeslimatDurumu)
    {
      $this->TeslimatTarihi = $TeslimatTarihi->format(\DateTime::ATOM);
      $this->SonHareketTarihi = $SonHareketTarihi->format(\DateTime::ATOM);
      $this->TeslimatDurumu = $TeslimatDurumu;
    }

    /**
     * @return \DateTime
     */
    public function getTeslimatTarihi()
    {
      if ($this->TeslimatTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TeslimatTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TeslimatTarihi
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatBilgisi
     */
    public function setTeslimatTarihi(\DateTime $TeslimatTarihi)
    {
      $this->TeslimatTarihi = $TeslimatTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslimAlan()
    {
      return $this->TeslimAlan;
    }

    /**
     * @param string $TeslimAlan
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatBilgisi
     */
    public function setTeslimAlan($TeslimAlan)
    {
      $this->TeslimAlan = $TeslimAlan;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSonHareketTarihi()
    {
      if ($this->SonHareketTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SonHareketTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SonHareketTarihi
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatBilgisi
     */
    public function setSonHareketTarihi(\DateTime $SonHareketTarihi)
    {
      $this->SonHareketTarihi = $SonHareketTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getSonDurum()
    {
      return $this->SonDurum;
    }

    /**
     * @param string $SonDurum
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatBilgisi
     */
    public function setSonDurum($SonDurum)
    {
      $this->SonDurum = $SonDurum;
      return $this;
    }

    /**
     * @return string
     */
    public function getSonBulunduguYer()
    {
      return $this->SonBulunduguYer;
    }

    /**
     * @param string $SonBulunduguYer
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatBilgisi
     */
    public function setSonBulunduguYer($SonBulunduguYer)
    {
      $this->SonBulunduguYer = $SonBulunduguYer;
      return $this;
    }

    /**
     * @return string
     */
    public function getSonHareket()
    {
      return $this->SonHareket;
    }

    /**
     * @param string $SonHareket
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatBilgisi
     */
    public function setSonHareket($SonHareket)
    {
      $this->SonHareket = $SonHareket;
      return $this;
    }

    /**
     * @return int
     */
    public function getTeslimatDurumu()
    {
      return $this->TeslimatDurumu;
    }

    /**
     * @param int $TeslimatDurumu
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatBilgisi
     */
    public function setTeslimatDurumu($TeslimatDurumu)
    {
      $this->TeslimatDurumu = $TeslimatDurumu;
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslimatAciklamasi()
    {
      return $this->TeslimatAciklamasi;
    }

    /**
     * @param string $TeslimatAciklamasi
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatBilgisi
     */
    public function setTeslimatAciklamasi($TeslimatAciklamasi)
    {
      $this->TeslimatAciklamasi = $TeslimatAciklamasi;
      return $this;
    }

}
