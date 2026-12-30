<?php

namespace Apifreaks\Types;

enum DomainAvailabilitySuggestionsV2ResponseDomainAvailableResponseDomainAvailableResponseItemLifecycleStage: string
{
    case Registered = "registered";
    case Expired = "expired";
    case Redemption = "redemption";
    case PendingDelete = "pending_delete";
    case Restricted = "restricted";
}
