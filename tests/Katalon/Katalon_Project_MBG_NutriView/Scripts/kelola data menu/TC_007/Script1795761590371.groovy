import static com.kms.katalon.core.checkpoint.CheckpointFactory.findCheckpoint
import static com.kms.katalon.core.testcase.TestCaseFactory.findTestCase
import static com.kms.katalon.core.testdata.TestDataFactory.findTestData
import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import static com.kms.katalon.core.testobject.ObjectRepository.findWindowsObject
import com.kms.katalon.core.checkpoint.Checkpoint as Checkpoint
import com.kms.katalon.core.cucumber.keyword.CucumberBuiltinKeywords as CucumberKW
import com.kms.katalon.core.llm.keyword.LlmKeywords as LLM
import com.kms.katalon.core.mobile.keyword.MobileBuiltInKeywords as Mobile
import com.kms.katalon.core.model.FailureHandling as FailureHandling
import com.kms.katalon.core.testcase.TestCase as TestCase
import com.kms.katalon.core.testdata.TestData as TestData
import com.kms.katalon.core.testng.keyword.TestNGBuiltinKeywords as TestNGKW
import com.kms.katalon.core.testobject.TestObject as TestObject
import com.kms.katalon.core.webservice.keyword.WSBuiltInKeywords as WS
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import com.kms.katalon.core.windows.keyword.WindowsBuiltinKeywords as Windows
import internal.GlobalVariable as GlobalVariable
import org.openqa.selenium.Keys as Keys

WebUI.openBrowser('')

WebUI.navigateToUrl('http://127.0.0.1:8000/login')

WebUI.setText(findTestObject('Page_MBG NutriView - LOGIN/input_Masukkan username petugas'), 'admin_uji')

WebUI.setEncryptedText(findTestObject('Page_MBG NutriView - LOGIN/input_'), 'N8RiBJpa7UnwQpFljwZeMA==')

WebUI.click(findTestObject('Page_MBG NutriView - LOGIN/button_Masuk ke Sistem'))

WebUI.click(findTestObject('Page_Dashboard Admin - SPPG Ujung Lare Parepare/a_Data Menu'))

WebUI.click(findTestObject('Page_Data Menu - SPPG Ujung Lare Parepare/a_Tambah Menu'))

WebUI.setText(findTestObject('Page_Data Menu - SPPG Ujung Lare Parepare/input_Contoh_ Paket Nasi Ayam Semur  Tempe'), 'nasi telur ayam')

WebUI.selectOptionByValue(findTestObject('Page_Data Menu - SPPG Ujung Lare Parepare/select_bahan_ids'), '1', false)

WebUI.click(findTestObject('Page_Data Menu - SPPG Ujung Lare Parepare/button_Tambah Bahan'))

WebUI.selectOptionByValue(findTestObject('Page_Data Menu - SPPG Ujung Lare Parepare/select_bahan_ids_1'), '8', false)

WebUI.click(findTestObject('Page_Data Menu - SPPG Ujung Lare Parepare/button_action_type'))

