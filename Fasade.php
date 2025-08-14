<?php
class WorkerFasade
{
    private Developer $developer;
    private Designer $designer;


    public function __construct(Developer $developer, Designer $designer)
    {
        $this->developer = $developer;
        $this->designer = $designer;
    }

    public function startWork()
    {
        $this->developer->startDevelop();
        $this->designer->startDesign();
    }

    public function stopWork()
    {
        $this->developer->stopDevelop();
        $this->designer->stopDesign();
    }
}

class Developer
{
    public function startDevelop()
    {
        var_dump('Start develop' . PHP_EOL);
    }

    public function stopDevelop()
    {
        var_dump('Stop develop' . PHP_EOL);
    }
}

class Designer
{
    public function startDesign()
    {
        var_dump('Start design' . PHP_EOL);
    }

    public function stopDesign()
    {
        var_dump('Stop design' . PHP_EOL);
    }
}

$developer = new Developer;
$designer = new Designer;


$worker = new WorkerFasade($developer, $designer);
$worker->startWork();
