<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfKCariSozlesmeAnalizRaporu implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var KCariSozlesmeAnalizRaporu[] $KCariSozlesmeAnalizRaporu
     */
    protected $KCariSozlesmeAnalizRaporu = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return KCariSozlesmeAnalizRaporu[]
     */
    public function getKCariSozlesmeAnalizRaporu()
    {
      return $this->KCariSozlesmeAnalizRaporu;
    }

    /**
     * @param KCariSozlesmeAnalizRaporu[] $KCariSozlesmeAnalizRaporu
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfKCariSozlesmeAnalizRaporu
     */
    public function setKCariSozlesmeAnalizRaporu(array $KCariSozlesmeAnalizRaporu = null)
    {
      $this->KCariSozlesmeAnalizRaporu = $KCariSozlesmeAnalizRaporu;
      return $this;
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset An offset to check for
     * @return boolean true on success or false on failure
     */
    public function offsetExists($offset)
    {
      return isset($this->KCariSozlesmeAnalizRaporu[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return KCariSozlesmeAnalizRaporu
     */
    public function offsetGet($offset)
    {
      return $this->KCariSozlesmeAnalizRaporu[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param KCariSozlesmeAnalizRaporu $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->KCariSozlesmeAnalizRaporu[] = $value;
      } else {
        $this->KCariSozlesmeAnalizRaporu[$offset] = $value;
      }
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to unset
     * @return void
     */
    public function offsetUnset($offset)
    {
      unset($this->KCariSozlesmeAnalizRaporu[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return KCariSozlesmeAnalizRaporu Return the current element
     */
    public function current()
    {
      return current($this->KCariSozlesmeAnalizRaporu);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->KCariSozlesmeAnalizRaporu);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->KCariSozlesmeAnalizRaporu);
    }

    /**
     * Iterator implementation
     *
     * @return boolean Return the validity of the current position
     */
    public function valid()
    {
      return $this->key() !== null;
    }

    /**
     * Iterator implementation
     * Rewind the Iterator to the first element
     *
     * @return void
     */
    public function rewind()
    {
      reset($this->KCariSozlesmeAnalizRaporu);
    }

    /**
     * Countable implementation
     *
     * @return KCariSozlesmeAnalizRaporu Return count of elements
     */
    public function count()
    {
      return count($this->KCariSozlesmeAnalizRaporu);
    }

}
