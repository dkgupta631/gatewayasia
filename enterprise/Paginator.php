<?php

class Paginator
{
    public $limit = 50;
    public $offset = 0;
    private $total_count = 0;
    private $next = false;
    private $prev = false;
    private $page = 1;
    private $base_url = "";

    public function __construct($page, $base_url = '')
    {
        $this->base_url = $base_url;
        if ($page >= 1) {
            $this->page = $page;

            if ($page > 1) {
                $this->prev = true;
            }
            $this->offset = ((int)$this->page - 1) * $this->limit;
        }
    }

    public function setTotalCount($total_count)
    {
        $this->total_count = $total_count;
        if (($this->offset + $this->limit) < $this->total_count) {
            $this->next = true;
        }
    }

    public function hasNext()
    {
        return $this->next;
    }

    public function hasPrevious()
    {
        return $this->prev;
    }

    public function getNextUrl()
    {
        return (!empty($this->base_url) ? $this->base_url : "") . '?page=' . ($this->page + 1);
    }

    public function getPrevUrl()
    {
        return (!empty($this->base_url) ? $this->base_url : "") . '?page=' . ($this->page - 1);
    }
}

