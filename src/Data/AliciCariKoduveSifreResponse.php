<?php

namespace FurkanMeclis\SuratKargo\Data;

class AliciCariKoduveSifreResponse
{

    /**
     * @var AliciCariKoduveSifreResult $AliciCariKoduveSifreResult
     */
    protected $AliciCariKoduveSifreResult = null;

    /**
     * @param AliciCariKoduveSifreResult $AliciCariKoduveSifreResult
     */
    public function __construct($AliciCariKoduveSifreResult)
    {
      $this->AliciCariKoduveSifreResult = $AliciCariKoduveSifreResult;
    }

    /**
     * @return AliciCariKoduveSifreResult
     */
    public function getAliciCariKoduveSifreResult()
    {
      return $this->AliciCariKoduveSifreResult;
    }

    /**
     * @param AliciCariKoduveSifreResult $AliciCariKoduveSifreResult
     * @return \FurkanMeclis\SuratKargo\Data\AliciCariKoduveSifreResponse
     */
    public function setAliciCariKoduveSifreResult($AliciCariKoduveSifreResult)
    {
      $this->AliciCariKoduveSifreResult = $AliciCariKoduveSifreResult;
      return $this;
    }

}
