<?php

namespace Apifreaks\Types;

enum BulkDomainAvailabilityCheckV2ResponseBulkDomainAvailabilityResponseItemLifecycleStage: string
{
    case Registered = "registered";
    case Expired = "expired";
    case Redemption = "redemption";
    case PendingDelete = "pending_delete";
    case Restricted = "restricted";
}
