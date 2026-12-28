import ipaddress


def service_mac(ip):
    # Docker's random MACs sometimes start with 22, which ZeroTier reserves for
    # its own members on our network, making the container unreachable from other hosts.
    return "02:42:" + ipaddress.IPv4Address(ip).packed.hex(":")


class FilterModule:
    def filters(self):
        return {"service_mac": service_mac}
