<?php
declare(strict_types=1);

namespace Miklcct\NationalRailTimetable\Views\Components;

use Miklcct\NationalRailTimetable\Views\ServiceView;
use Miklcct\NationalRailTimetable\Views\ViewMode;
use Miklcct\RailOpenTimetableData\DomainModels\Service;
use Miklcct\RailOpenTimetableData\Enums\ShortTermPlanning;
use Miklcct\RailOpenTimetableData\Models\ServiceProperty;
use Miklcct\ThinPhpApp\View\PhpTemplate;
use Psr\Http\Message\StreamFactoryInterface;
use function Miklcct\ThinPhpApp\Escaper\html;

class ServiceInformation extends PhpTemplate {
    public function __construct(
        StreamFactoryInterface $streamFactory
        , protected readonly Service $service
        , protected readonly ServiceProperty $serviceProperty
        , protected readonly bool $wtt
        , protected readonly ViewMode $fromViewMode
        , protected readonly bool $permanentOnly
    ) {
        parent::__construct($streamFactory);
    }

    protected function getPathToTemplate() : string {
        return __DIR__ . '/../../../resource/templates/service_information.phtml';
    }

    protected function showRsidWithPortionDescription(string $rsid) : string {
        $main = substr($rsid, 0, 6);
        $suffix = (int)substr($rsid, 6, 2);
        if ($suffix === 0) {
            return '<span class="train_number">' . html($main) . '</span>';
        }
        $portions = [];
        for ($i = 0; $i < 8; ++$i) {
            if ($suffix & 1 << $i) {
                $portions[] = $i + 1;
            }
        }
        return '<span class="train_number">' . html($main) . '</span>' . ' (Portion ' . implode(' & ', $portions) . ')';
    }
    
    protected function getPermanentSwitchLink() : ?string {
        return $this->service->shortTermPlanning === ShortTermPlanning::OVERLAY 
            ? sprintf('<a href="%s">Tap here for the base schedule instead</a>', html(ServiceView::getServiceUrl($this->service->uid, $this->service->date, true, $this->fromViewMode, $this->wtt)))
            : ($this->permanentOnly 
                ? sprintf('<a href="%s">Tap here for the actual schedule on %s instead</a>', html(ServiceView::getServiceUrl($this->service->uid, $this->service->date, false, $this->fromViewMode, $this->wtt)), $this->service->date)
                : null
            );
    }
}