import com.atlassian.confluence.impl.user.preferences.UserPreferencesImpl;
import com.atlassian.confluence.impl.user.preferences.dao.UserPreferencesDao;
import com.atlassian.sal.api.user.UserKey;
import java.lang.reflect.Proxy;
import java.util.Optional;

// Fails the image build if autowatch is on for a user without saved email settings.
public class AutowatchCheck {
    public static void main(String[] args) {
        var nothingSaved = (UserPreferencesDao) Proxy.newProxyInstance(
            AutowatchCheck.class.getClassLoader(),
            new Class<?>[] {UserPreferencesDao.class},
            (proxy, method, methodArgs) -> Optional.empty());

        if (new UserPreferencesImpl(new UserKey("any"), nothingSaved).isWatchingOwnContent()) {
            throw new IllegalStateException("Autowatch is still on by default");
        }
    }
}
