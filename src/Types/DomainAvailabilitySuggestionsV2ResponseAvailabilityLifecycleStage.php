<?php

namespace Apifreaks\Types;

enum DomainAvailabilitySuggestionsV2ResponseAvailabilityLifecycleStage: string
{
    case Registered = "registered";
    case Expired = "expired";
    case Redemption = "redemption";
    case PendingDelete = "pending_delete";
    case Restricted = "restricted";
}
